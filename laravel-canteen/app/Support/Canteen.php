<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Canteen
{
    public static function sha256(?string $value): string
    {
        return hash('sha256', $value ?? '');
    }

    public static function user(): ?array
    {
        return session('user');
    }

    public static function fullName(string $username, string $role): string
    {
        $table = match ($role) {
            'Student' => 'students',
            'Teacher' => 'teachers',
            'Staff' => 'employees',
            default => null,
        };

        $key = match ($role) {
            'Student' => 'student_id',
            'Teacher' => 'teacher_id',
            'Staff' => 'employee_id',
            default => null,
        };

        if (!$table || !$key) {
            return $username;
        }

        $person = DB::table($table)->where($key, $username)->first();

        return $person ? trim($person->first_name.' '.$person->last_name) : $username;
    }

    /**
     * The canteen a Staff account is assigned to, or null if unassigned
     * (unassigned employees see/act on data across all canteens).
     * Was previously duplicated as a private method in both
     * EmployeeController and AdminController.
     */
    public static function employeeCanteen(): ?object
    {
        $user = self::user();
        if (!$user) {
            return null;
        }

        $employee = DB::table('employees')->where('employee_id', $user['username'])->first();
        if (!$employee || !$employee->canteen_id) {
            return null;
        }

        return DB::table('canteens')->where('id', $employee->canteen_id)->first();
    }

    public static function personId(string $username, string $role): ?int
    {
        $map = [
            'Student' => ['students', 'student_id'],
            'Teacher' => ['teachers', 'teacher_id'],
            'Staff' => ['employees', 'employee_id'],
        ];

        if (!isset($map[$role])) {
            return null;
        }

        [$table, $key] = $map[$role];
        $row = DB::table($table)->where($key, $username)->first();

        return $row?->id;
    }

    public static function defaultPassword(object $person, string $idField): string
    {
        $last = preg_replace('/\s+/', '', $person->last_name ?: 'User');
        $last = ucfirst(strtolower($last));

        return $last.$person->{$idField}.'!';
    }

    public static function orderTotal(int $orderId): float
    {
        return (float) DB::table('order_items')
            ->join('menu_items', 'menu_items.id', '=', 'order_items.item_id')
            ->where('order_items.order_id', $orderId)
            ->sum(DB::raw('order_items.quantity * menu_items.price'));
    }

    public static function orderExpirySeconds(): int
    {
        static $cached = null;
        if ($cached === null) {
            $val = DB::table('settings')->where('key', 'order_expiry_seconds')->value('value');
            $cached = $val !== null ? (int) $val : 900;
        }
        return $cached;
    }

    public static function orderExpiryLabel(): string
    {
        $s = self::orderExpirySeconds();
        if ($s < 60) {
            return $s . ' ' . ($s === 1 ? 'second' : 'seconds');
        }
        $m = intdiv($s, 60);
        return $m . ' ' . ($m === 1 ? 'minute' : 'minutes');
    }

    public static function expireUnpaidOrders(): int
    {
        $expired = DB::table('orders')
            ->where('status', 'pending')
            ->where('updated_at', '<=', now()->subSeconds(self::orderExpirySeconds()))
            ->pluck('id');

        if ($expired->isEmpty()) {
            return 0;
        }

        DB::table('orders')
            ->whereIn('id', $expired)
            ->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);

        $label = self::orderExpiryLabel();
        foreach ($expired as $orderId) {
            self::log('AutoCancel', 'Order', (string) $orderId, "Unpaid order cancelled after {$label}.");
        }

        return $expired->count();
    }

    public static function transactionCode(int $id): string
    {
        return 'TXN-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    public static function log(string $action, string $entityType, string $entityKey, ?string $details = null): void
    {
        $user = self::user();

        DB::table('activitylogs')->insert([
            'OccurredAt' => now(),
            'ActorUsername' => $user['username'] ?? 'system',
            'ActorRole' => $user['role'] ?? 'Unknown',
            'Action' => $action,
            'EntityType' => $entityType,
            'EntityKey' => $entityKey,
            'Details' => $details,
        ]);
    }
}
