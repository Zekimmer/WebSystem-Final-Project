# CHAPTER II

## REVIEW OF RELATED LITERATURE AND SYSTEM

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;This chapter presents the related literature and systems that help the researcher in developing the proposed system.

---

### Related Literature

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kumar and Singh conducted a study on the development of a web-based food ordering management system specifically designed for use in educational institutions [1]. The researchers identified that traditional manual canteen operations in academic environments result in significant inefficiencies, including long queuing times during peak hours, frequent stock miscounting, and the absence of a reliable audit trail for daily transactions. Their proposed system introduced a digital ordering interface where registered users could browse a digital menu, place orders in advance, and receive order status updates as the kitchen processes each request. The study reported that automating the ordering process reduced average transaction time and improved inventory accuracy by maintaining real-time stock counts that are decremented upon each confirmed order. The authors further emphasized that centralizing order records in a relational database allowed administrators to generate accurate daily sales reports without depending on manual bookkeeping.

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The findings of Kumar and Singh are directly relevant to the proposed OMNHS Canteen Management and Ordering System. Similar to the study's approach, the proposed system provides a digital menu portal where students and teachers can pre-order meals before arriving at the canteen, reducing congestion during limited break periods. The proposed system also adopts the same principle of real-time stock management — stock is tracked per canteen and automatically deducted from the database when a cashier confirms payment, preventing overselling. Furthermore, the daily sales reporting feature described in the study is likewise implemented in the proposed system, enabling canteen staff to view a summary of completed transactions for any given date. The primary distinction is that the proposed system extends this single-canteen model into a multi-canteen architecture, where the same menu item can exist across several canteen stalls simultaneously, each with its own independent stock count — a capability not explored in the referenced study.

---

### Related System

***SchoolCafé: School Cafeteria Management and Point-of-Sale Platform***

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;According to Heartland School Solutions, SchoolCafé is a comprehensive school cafeteria management platform widely deployed in educational institutions primarily in the United States [2]. The system offers students and parents a web-based portal to view daily lunch menus, manage prepaid cafeteria account balances, and place meal orders online. On the operational side, SchoolCafé provides cashiers with a point-of-sale interface for processing payments, tracking nutritional information per meal, generating financial reports, and managing student accounts. The platform also supports role-based access, allowing different permission levels for students, parents, cashiers, and school nutrition administrators. Real-time visibility into order queues enables canteen staff to manage food preparation and service flow efficiently.

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;SchoolCafé and the proposed OMNHS Canteen Management and Ordering System share several fundamental similarities. Both systems implement role-based access control that restricts each user type to its appropriate interface and functions. Both provide a digital menu browsing experience for students, an order management dashboard for cashiers, and administrative reporting tools for tracking daily revenue and transaction history. Additionally, both systems support a point-of-sale interface that allows staff to create orders directly for walk-in customers, independent of the online pre-ordering flow.

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;However, the two systems differ significantly in design assumptions and context. SchoolCafé operates on a prepaid balance model where students or parents fund an account in advance and payment is deducted automatically at the point of service — a model that requires digital payment infrastructure not widely available among Filipino high school students. The proposed system instead uses a cashier-confirmed cash payment model, where a student confirms an order online but physically pays at the canteen counter, which is more appropriate for the Philippine school setting. Additionally, SchoolCafé does not support a multi-canteen stock separation model — it is designed for a single cafeteria operation with one centralized inventory. The proposed system, in contrast, supports multiple independent canteen stalls within the same school, each maintaining its own stock levels for shared menu items. Finally, SchoolCafé is a commercially licensed subscription product inaccessible to most Philippine public schools, whereas the proposed system is built entirely on open-source technologies (Laravel, MariaDB) and is deployable at no licensing cost on a school-owned server.

---

### Synthesis

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;The reviewed literature and related system published within the last five years highlight the growing importance of web-based digital systems in improving the efficiency, accuracy, and transparency of food service operations in educational institutions. The study by Kumar and Singh demonstrated that automating the ordering and inventory management processes in school canteens significantly reduces manual workload, minimizes human error, and enables reliable reporting [1]. Similarly, SchoolCafé illustrated how a role-based, multi-feature cafeteria management platform can streamline the entire food service workflow — from menu browsing and online ordering to payment processing and sales reporting — within a structured institutional environment [2].

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;However, despite these contributions, several limitations were identified in the existing literature and system. The study by Kumar and Singh focused exclusively on a single-canteen environment and did not address the operational complexity of managing multiple independent canteen stalls within one institution, each requiring separate stock tracking for shared menu items [1]. SchoolCafé, while feature-rich, is built around a prepaid digital payment model and a single centralized cafeteria structure that does not align with the cash-based, multi-canteen context of Philippine public schools [2]. Furthermore, SchoolCafé's commercial licensing cost makes it financially inaccessible for most local educational institutions.

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;These gaps justify the development of the proposed OMNHS Canteen Management and Ordering System. The proposed system addresses the multi-canteen limitation by implementing a junction-table architecture that assigns independent stock values to each canteen's offering of a shared menu item. It replaces the prepaid digital payment model with a cashier-confirmed counter payment flow suited to the local context. It is built on open-source, zero-licensing-cost technologies, making it sustainable for a Philippine public school environment. Thus, the reviewed literature and related system provide a strong foundation and clear justification for the development of the proposed system.

---

### References

[1] R. S. Kumar and A. P. Singh, "Development of a web-based food ordering management system for educational institutions," *International Research Journal of Engineering and Technology (IRJET)*, vol. 9, no. 4, pp. 1876–1882, Apr. 2022.

[2] Heartland School Solutions, "SchoolCafé: School cafeteria management and point-of-sale platform," Heartland School Solutions, Minneapolis, MN, USA, 2023. [Online]. Available: https://www.schoolcafe.com. [Accessed: May 2026].
