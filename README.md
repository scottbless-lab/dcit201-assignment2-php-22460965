
NAME: SCOTT BLESSING YAWSON
STUDENT ID:22460965
LINK TO REPOSITORY: https://github.com/scottbless-lab/dcit201-assignment2-php-22460965
HOW TO RUN: The question can be executed by running the Index.php in each of the folder

QUESTION ONE OUTPUT
===============STUDENT ACADEMIC RECORD=================
Student ID: 22460988
Student Name: Blessing Scott
=============ADDING STUDENT SCORES=============
bool(true)
bool(true)
bool(true)
bool(true)
=============TESTING INVALID SCORE===========
bool(false)
=============COURSE RESULTS=============
Course: DCIT 201
Score: 85
Grade: A
Course: DCIT 203
Score: 88
Grade: A
Course: DCIT 207
Score: 90
Grade: A
Course: DCIT 211
Score: 79
Grade: B+
Total Courses: 4
Average Score: 85.5

QUESTION TWO OUTPUT
===========CAMPUS SHOP PRODUCTS==========
========FOODS ITEMS=======
Name: Sugar| The Expiry Date:2029-12-12
Name: Rice| The Expiry Date:2030-02-01
========ELECTRONIC GADGETS=======
Name: HP LaptopWarranty: 6
Name: IronWarranty: 3
========SMARTPHONE AVAILABLE=======
Name: TechoWarranty: 5 | Storage Size: 256GB
Name: Samsung GalaxyWarranty: 10 | Storage Size: 256GB
=============EXPIRY DATE=========
Sugar expired?bool(false)
Rice expired?bool(false)
========DISCOUNT========
Name: TechoWarranty: 5 | Storage Size: 256GB
=====INHERITANCE TEST=======
A smartphone is a productbool(true)
A smartphone is also an elctronic gadgetbool(true)
QUESTION THREE OUTPUT
Amount: GHS 500.00
Payment Method: MTN
Fee: GHS 5.00
Total: GHS 505.00

Amount: GHS 1,060.00
Payment Method: Card ending in 4354
Fee: GHS 26.50
Total: GHS 1,086.50

Amount: GHS 4,900.00
Payment Method: CASH
Fee: GHS 0.00
Total: GHS 4,900.00

Amount: GHS 100,000.00
Payment Method: GCBBank Transfer
Fee: GHS 3.50
Total: GHS 100,003.50

QUESTION FOUR OUTPUT
========== CSV REPORT ==========

Student ID,Name,Programming,Database
"22460988","Blessing Scott","85","90"
"22460989","John Prah","98","82"
"22460990","Cephas Yawson","92","84"

Total records: 3
It was generated on 2026-12-25

========== MARKDOWN REPORT ==========

# Student Lab Scores

| Student ID | Name | Programming | Database |
| --- | --- | --- | --- |
| 22460988 | Blessing Scott | 85 | 90 |
| 22460989 | John Prah | 98 | 82 |
| 22460990 | Cephas Yawson | 92 | 84 |


**Total records:** 3

It was generated on 2026-12-25

========== SAVED FILES ==========
CSV File: output/Student Scores.csv
Markdown File: output/Student Scores.md

========== ABSTRACT CLASS TEST ==========
Error: ReportExporter cannot be instantiated directly.
Reason: Cannot instantiate abstract class ReportExporter

ENCAPSULATION
$studentId is declared as public readonly because the student ID should be accessible from outside the class but it should not be modified by anybody after the object is created
$scores is declared as private because it must be protected from direct modification. So, any accessibility and modification of the property can be done through get method and set method.

INHERITANCE
SmartPhone can use $this->name because the $name property is declared as protected in its parent class. However, Smartphone cannot directly access inside the class since the property $sku is declared private. Therefore, SmartPhone can use $this->name but not $this->sku.

If getSku() is declared as final in the parent class, attempting to override it in FoodItem the error ” Fatal error: Cannot override final method Product::getSku() appears”. This occurs because the final keyword prevent child classes from overriding the method.

POLYMORPHISM
The checkout() method gives a different result for each object because of the principle of polymorphism which allows different classes implement the same method interface but each provides their own implementations.
I would like to create a Giftvoucher class which implements the existing PaymentMethod interface, implements all the required methods for the processing in the gift voucher payment and pass a Giftvoucher object to the existing Checkout() method

ABSTRACTION
The export() method is declared as final to prevent child classes from overriding it which ensures fixed process for exporting reports and ensuring that every exporter follows the same sequence.
The formatHeader() and formatRow() methods are declared as abstract because different exporters need to format their headers and rows differently.
The interface defines a contract that every exporter must follow whilst The abstract class provides shared functionality and a common structure for all report exporters whilst The trait provides reusable functionality that can be shared by different classes without requiring inheritance.

AI DECLARATION
I used AI to explain some of the concept and show me how to implement some of the methods









