# dcit201---assignment2---php---22453617-
<!-- Name: Odai Edmond Nii Afotey
Student ID: 22453617
Repository: https://github.com/dde1270/dcit201-assignment2-php-22453617.git

Question 1: Encapsulation
Run:
cd q1-encapsulation
php index.php
Output:
DCIT 201, 85: added
MATH 122, 72.5: added
STAT 112, 58: added
CBAS 210, 105: rejected
DCIT 201 again: rejected
dcit201, 60: rejected
Courses: 3
DCIT 201 score: 85
Average: 71.83
Grade for DCIT 201: A
Grade for MATH 122: B
Grade for STAT 112: D+
Grade for MATH 126: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId

Question 2: Inheritance
Run:
cd q2-inheritance
php index.php
Output:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 is not expired
FD-002 is expired
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
Is a Product: yes
SmartPhone extends ElectronicItem
ElectronicItem extends Product

Error:
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php

Question 3: Polymorphism
Run:
cd q3-polymorphism
php index.php
Output:
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0

Question 4: Abstraction
Run:
cd q4-abstraction
php index.php
Output:
ID,Name,Score
11012345,Ama Mensah,85
11023456,Kofi Boateng,72
11034567,Efua Sam,64
Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 11012345 | Ama Mensah | 85 |
| 11023456 | Kofi Boateng | 72 |
| 11034567 | Efua Sam | 64 |

Records: 3. Generated on 2026-12-27

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter

AI use:
I used Claude to explain concepts and generate code for some unfamiliar concepts. -->