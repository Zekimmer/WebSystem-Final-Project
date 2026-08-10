<?php

namespace App\Http\Controllers;

use App\Support\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    private array $config = [
        'students' => ['table' => 'students', 'id' => 'student_id', 'role' => 'Student', 'extra' => ['grade_level', 'section']],
        'teachers' => ['table' => 'teachers', 'id' => 'teacher_id', 'role' => 'Teacher', 'extra' => ['department']],
        'employees' => ['table' => 'employees', 'id' => 'employee_id', 'role' => 'Staff', 'extra' => ['position']],
    ];

    public function dashboard()
    {
        $stats = [
            'users' => DB::table('loginusers')->count(),
            'locked' => DB::table('loginusers')->where('IsActive', false)->count(),
            'canteens' => DB::table('canteens')->where('is_active', true)->count(),
            'students' => DB::table('students')->count(),
            'teachers' => DB::table('teachers')->count(),
            'employees' => DB::table('employees')->count(),
        ];
        $logs = DB::table('activitylogs')->latest('OccurredAt')->limit(10)->get();

        return view('superadmin.dashboard', compact('stats', 'logs'));
    }

    public function users()
    {
        $users = DB::table('loginusers')->orderBy('Role')->orderBy('Username')->get();
        return view('superadmin.users', compact('users'));
    }

    public function toggleUser(int $id)
    {
        $user = DB::table('loginusers')->where('Id', $id)->first();
        abort_if(!$user, 404);

        if ($user->Role === 'SuperAdmin') {
            return back()->with('error', 'You cannot lock the main SuperAdmin account.');
        }

        DB::table('loginusers')->where('Id', $id)->update(['IsActive' => !$user->IsActive]);
        Canteen::log($user->IsActive ? 'LockUser' : 'UnlockUser', 'LoginUser', $user->Username);

        return back()->with('success', 'User status updated.');
    }

    public function archiveUser(int $id)
    {
        $user = DB::table('loginusers')->where('Id', $id)->first();
        abort_if(!$user, 404);

        if ($user->Role === 'SuperAdmin') {
            return back()->with('error', 'You cannot archive the main SuperAdmin account.');
        }

        DB::table('loginusers')->where('Id', $id)->update(['IsActive' => false]);
        Canteen::log('Archive', 'LoginUser', $user->Username, 'Archived login.');

        return back()->with('success', 'User archived.');
    }

    // Canteen management

    public function canteens()
    {
        $canteens = DB::table('canteens')->orderBy('name')->get();
        return view('superadmin.canteens', compact('canteens'));
    }

    public function createCanteen()
    {
        $canteen = null;
        return view('superadmin.canteen-form', compact('canteen'));
    }

    public function storeCanteen(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:canteens,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_open'] = true;
        $data['is_active'] = true;

        DB::table('canteens')->insert($data);
        Canteen::log('Create', 'Canteen', $data['name']);

        return redirect()->route('superadmin.canteens')->with('success', 'Canteen created.');
    }

    public function editCanteen(int $id)
    {
        $canteen = DB::table('canteens')->where('id', $id)->first();
        abort_if(!$canteen, 404);
        return view('superadmin.canteen-form', compact('canteen'));
    }

    public function updateCanteen(Request $request, int $id)
    {
        $canteen = DB::table('canteens')->where('id', $id)->first();
        abort_if(!$canteen, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', "unique:canteens,name,{$id}"],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_open'] = $request->boolean('is_open');

        DB::table('canteens')->where('id', $id)->update($data);
        Canteen::log('Update', 'Canteen', $data['name']);

        return redirect()->route('superadmin.canteens')->with('success', 'Canteen updated.');
    }

    public function toggleCanteen(int $id)
    {
        $canteen = DB::table('canteens')->where('id', $id)->first();
        abort_if(!$canteen, 404);

        DB::table('canteens')->where('id', $id)->update(['is_active' => !$canteen->is_active]);
        Canteen::log($canteen->is_active ? 'DeactivateCanteen' : 'ActivateCanteen', 'Canteen', $canteen->name);

        return back()->with('success', 'Canteen status updated.');
    }

    // People management

    public function people(string $type)
    {
        $cfg = $this->config[$type];
        $people = DB::table($cfg['table'])->where('is_active', true)->orderBy('last_name')->paginate(10);

        $canteens = $type === 'employees' ? DB::table('canteens')->where('is_active', true)->orderBy('name')->get() : collect();

        return view('superadmin.people', compact('people', 'type', 'cfg', 'canteens'));
    }

    public function importStudents(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'Unable to read the uploaded CSV file.');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'The CSV file is empty.');
        }

        $header = array_map(fn ($value) => $this->normalizeCsvKey($value), $header);
        $createdStudents = 0;
        $createdLogins = 0;
        $updatedStudents = 0;
        $skippedRows = 0;
        $rowNumber = 1;
        $newCredentials = [];

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                $record = $this->combineCsvRow($header, $row);

                $studentId = trim($record['student_id'] ?? $record['studentid'] ?? $record['lrn'] ?? '');
                $firstName = trim($record['first_name'] ?? $record['firstname'] ?? '');
                $lastName = trim($record['last_name'] ?? $record['lastname'] ?? '');
                $gradeLevel = trim($record['grade_level'] ?? $record['gradelevel'] ?? $record['grade'] ?? '');
                $section = trim($record['section'] ?? '');

                if ($studentId === '' || $firstName === '' || $lastName === '') {
                    $skippedRows++;
                    continue;
                }

                $student = DB::table('students')->where('student_id', $studentId)->first();
                $studentData = [
                    'student_id' => $studentId,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'grade_level' => is_numeric($gradeLevel) ? (int) $gradeLevel : null,
                    'section' => $section !== '' ? $section : null,
                    'is_active' => true,
                ];

                if ($student) {
                    DB::table('students')->where('id', $student->id)->update($studentData);
                    $student = DB::table('students')->where('id', $student->id)->first();
                    $updatedStudents++;
                } else {
                    $studentIdPk = DB::table('students')->insertGetId($studentData);
                    $student = DB::table('students')->where('id', $studentIdPk)->first();
                    $createdStudents++;
                }

                $plain = $this->ensureLogin($student, $this->config['students']);
                if ($plain) {
                    $createdLogins++;
                    $newCredentials[] = "{$student->student_id} / {$plain}";
                } else {
                    DB::table('loginusers')
                        ->where('Username', $student->student_id)
                        ->where('Role', 'Student')
                        ->update(['IsActive' => true]);
                }
            }

            fclose($handle);

            Canteen::log(
                'Import',
                'StudentCSV',
                'batch',
                "Created students: {$createdStudents}; Updated students: {$updatedStudents}; Created logins: {$createdLogins}; Skipped rows: {$skippedRows}."
            );

            DB::commit();
        } catch (\Throwable $exception) {
            fclose($handle);
            DB::rollBack();

            return back()->with('error', "Import failed near row {$rowNumber}: {$exception->getMessage()}");
        }

        $message = "Import complete. Created students: {$createdStudents}. Updated students: {$updatedStudents}. Created logins: {$createdLogins}. Skipped rows: {$skippedRows}.";

        if ($newCredentials) {
            $message .= ' New credentials: '.implode('; ', array_slice($newCredentials, 0, 8));
            if (count($newCredentials) > 8) {
                $message .= '; and '.(count($newCredentials) - 8).' more.';
            }
        }

        return redirect()->route('superadmin.people', 'students')->with('success', $message);
    }

    public function createPerson(string $type)
    {
        $cfg = $this->config[$type];
        $person = null;
        $canteens = $type === 'employees' ? DB::table('canteens')->where('is_active', true)->orderBy('name')->get() : collect();
        return view('superadmin.person-form', compact('type', 'cfg', 'person', 'canteens'));
    }

    public function storePerson(Request $request, string $type)
    {
        $cfg = $this->config[$type];
        $data = $this->validatedPerson($request, $cfg);
        $data['is_active'] = true;
        if ($type !== 'students') {
            $data['password_hash'] = '';
        }
        if ($type === 'employees') {
            $data['canteen_id'] = $request->input('canteen_id') ?: null;
        }

        $id = DB::table($cfg['table'])->insertGetId($data);
        $person = DB::table($cfg['table'])->where('id', $id)->first();
        $plain = $this->ensureLogin($person, $cfg);
        Canteen::log('Create', ucfirst(rtrim($type, 's')), $person->{$cfg['id']});

        return redirect()->route('superadmin.people', $type)->with('success', "Record created. Username: {$person->{$cfg['id']}}".($plain ? ", Password: {$plain}" : ''));
    }

    public function editPerson(string $type, int $id)
    {
        $cfg = $this->config[$type];
        $person = DB::table($cfg['table'])->where('id', $id)->first();
        abort_if(!$person, 404);

        $canteens = $type === 'employees' ? DB::table('canteens')->where('is_active', true)->orderBy('name')->get() : collect();
        return view('superadmin.person-form', compact('type', 'cfg', 'person', 'canteens'));
    }

    public function updatePerson(Request $request, string $type, int $id)
    {
        $cfg = $this->config[$type];
        $data = $this->validatedPerson($request, $cfg, $id);
        $data['is_active'] = $request->boolean('is_active');
        if ($type === 'employees') {
            $data['canteen_id'] = $request->input('canteen_id') ?: null;
        }

        $old = DB::table($cfg['table'])->where('id', $id)->first();
        abort_if(!$old, 404);

        DB::table($cfg['table'])->where('id', $id)->update($data);

        DB::table('loginusers')->where('Username', $old->{$cfg['id']})->where('Role', $cfg['role'])->update([
            'Username' => $data[$cfg['id']],
            'IsActive' => $data['is_active'],
        ]);

        Canteen::log('Update', ucfirst(rtrim($type, 's')), $data[$cfg['id']]);
        return redirect()->route('superadmin.people', $type)->with('success', 'Record updated.');
    }

    public function archivePerson(string $type, int $id)
    {
        $cfg = $this->config[$type];
        $person = DB::table($cfg['table'])->where('id', $id)->first();
        abort_if(!$person, 404);

        DB::table($cfg['table'])->where('id', $id)->update(['is_active' => false]);
        DB::table('loginusers')->where('Username', $person->{$cfg['id']})->where('Role', $cfg['role'])->update(['IsActive' => false]);

        Canteen::log('Archive', ucfirst(rtrim($type, 's')), $person->{$cfg['id']});
        return back()->with('success', 'Record archived and login disabled.');
    }

    public function createLogin(string $type, int $id)
    {
        $cfg = $this->config[$type];
        $person = DB::table($cfg['table'])->where('id', $id)->first();
        abort_if(!$person, 404);

        $plain = $this->ensureLogin($person, $cfg);
        return back()->with($plain ? 'success' : 'error', $plain ? "Login created. Password: {$plain}" : 'Login already exists.');
    }

    public function resetPassword(string $type, int $id)
    {
        $cfg = $this->config[$type];
        $person = DB::table($cfg['table'])->where('id', $id)->first();
        abort_if(!$person, 404);

        $plain = Canteen::defaultPassword($person, $cfg['id']);
        DB::table('loginusers')->where('Username', $person->{$cfg['id']})->where('Role', $cfg['role'])->update([
            'PasswordHash' => Canteen::sha256($plain),
            'MustChangePassword' => true,
        ]);

        Canteen::log('ResetPassword', $cfg['role'].'Login', $person->{$cfg['id']});
        return back()->with('success', "Password reset to default: {$plain}");
    }

    private function validatedPerson(Request $request, array $cfg, ?int $ignoreId = null): array
    {
        $table = $cfg['table'];
        $idField = $cfg['id'];
        $unique = "unique:{$table},{$idField}".($ignoreId ? ",{$ignoreId}" : '');

        $rules = [
            $idField => ['required', 'string', 'max:20', $unique],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
        ];

        foreach ($cfg['extra'] as $field) {
            $rules[$field] = ['nullable', 'string', 'max:50'];
        }

        return $request->validate($rules);
    }

    private function ensureLogin(object $person, array $cfg): ?string
    {
        $username = $person->{$cfg['id']};
        $exists = DB::table('loginusers')->where('Username', $username)->where('Role', $cfg['role'])->exists();
        if ($exists) {
            return null;
        }

        $plain = Canteen::defaultPassword($person, $cfg['id']);
        DB::table('loginusers')->insert([
            'Username' => $username,
            'PasswordHash' => Canteen::sha256($plain),
            'Role' => $cfg['role'],
            'IsActive' => true,
            'MustChangePassword' => true,
            'CreatedAt' => now(),
        ]);

        Canteen::log('CreateLogin', $cfg['role'].'Login', $username);
        return $plain;
    }

    private function normalizeCsvKey(?string $value): string
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', trim($value ?? '')));
    }

    private function combineCsvRow(array $header, array $row): array
    {
        $record = [];

        foreach ($header as $index => $key) {
            if ($key === '') {
                continue;
            }

            $record[$key] = $row[$index] ?? '';
        }

        return $record;
    }

    public function settings()
    {
        $settings = DB::table('settings')->pluck('value', 'key');
        return view('superadmin.settings', compact('settings'));
    }

    public function saveSettings(Request $request)
    {
        $allowed = [10, 30, 60, 300, 600, 900];
        $expiry  = (int) $request->input('order_expiry_seconds', 900);
        if (!in_array($expiry, $allowed, true)) {
            $expiry = 900;
        }

        DB::table('settings')->updateOrInsert(
            ['key' => 'order_expiry_seconds'],
            ['value' => (string) $expiry]
        );

        $label = $expiry < 60
            ? $expiry . ($expiry === 1 ? ' second' : ' seconds')
            : intdiv($expiry, 60) . (intdiv($expiry, 60) === 1 ? ' minute' : ' minutes');

        Canteen::log('Update', 'Setting', 'order_expiry_seconds', "Changed to {$expiry} seconds ({$label}).");

        return back()->with('success', "Settings saved. Order expiry is now {$label}.");
    }
}
