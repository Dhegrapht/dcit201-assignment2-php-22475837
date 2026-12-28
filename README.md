# dcit201-assignment2-php-22475837
##Question 1:

private controls who can access a property — only code inside that same class can read or change it, not even from outside or from a subclass. readonly controls how many times a property can be set once it's assigned (which must happen inside the constructor), it can never be changed again, even by code inside the class itself. The two are independent of each other.

$studentId is public readonly because other code needs to be able to read a student's ID (public), but once a record is created, the ID should never change (readonly) a student's ID is permanent.

$scores is private instead, because it needs to stay mutable: addScore() adds new courses over time, so it can't be readonly. And it's kept private so that no outside code can bypass addScore()'s validation (the score range, duplicate, and format checks) by editing the array directly — any change to $scores has to go through the class's own rules.


##Question 2

SmartPhone can use $this->name because name is declared protected in Product — protected properties are hidden from outside code, but they're still inherited and directly accessible by any subclass in the chain (FoodItem, ElectronicItem, SmartPhone). $this->sku, by contrast, is declared private, which is stricter: it's locked to the exact class where it's declared and isn't visible to any subclass at all, no matter how far down the chain. The only way to get at the SKU from outside Product is through the public getSku() method, which Product controls completely.

Trying to override getSku() in FoodItem produced this error:
"Fatal error: Cannot override final method Product::getSku() in C:\Users\DELL\testdir\dcit201-assignment2-php-22475837\q2-inheritance\FoodItem.php on line 28"

This happens because getSku() is marked final in Product. final tells PHP that no subclass is ever allowed to redefine that method — it's enforced by the language itself, not just a convention. Since every product type should report its SKU identically, Product locks the method down so nothing further down the inheritance chain can change what it returns. When FoodItem tried to declare its own version, PHP refused to run the script at all and threw this fatal error instead.

## Question 3

checkout() only knows about the PaymentMethod interface — it calls $method->getName() and $method->getFee($amount) without ever knowing which concrete class it's actually holding. PHP decides at runtime which class's actual getName()/getFee() to run, based on the real object passed in — that's what lets MobileMoney, CardPayment, CashPayment, and BankTransfer each produce different output through the exact same line of code in checkout(). No if, switch, or instanceof is needed because the object itself already knows how to answer those two questions in its own way.

To support a new payment type like a gift voucher, I would only need to add one new class, e.g. GiftVoucher implements PaymentMethod, with its own getName() and getFee() logic — then it could be used anywhere PaymentMethod is expected, including being added to the $methods array. I would not need to change checkout() itself, the PaymentMethod interface, or any of the existing payment classes — that's the benefit of coding against an interface rather than specific classes.

##Question 4
export() is final because it defines the overall sequence every report must follow — build the header, add one line per row, then the footer — and that sequence is identical for every format (CSV, Markdown, or any future one). Marking it final locks that structure in place so no subclass can reorder or skip a step.

formatHeader() and formatRow() are abstract because they're the only parts that actually differ between formats — a CSV header is comma-separated, a Markdown header is a styled table row. ReportExporter has no way to know in advance what either should look like, so it leaves them as empty signatures with no body, forcing every subclass to supply its own version. A class left with even one unfilled abstract method can't be instantiated directly — which is exactly what the Caught: Cannot instantiate abstract class ReportExporter test demonstrates.

The three pieces play distinct roles: the interface (Exportable) is a pure contract with no logic — it just guarantees that anything implementing it has export() and getFileExtension(), which is what lets saveReport() accept any exporter without caring which concrete class it is. The abstract class (ReportExporter) provides a partial implementation — the shared skeleton (export()) and a shared helper (formatFooter()) — while deliberately leaving gaps for subclasses to fill, and it can't be instantiated on its own because it's incomplete. The trait (Timestampable) is unrelated to that interface/abstract-class hierarchy entirely — it's just a reusable chunk of behavior (stamp()) mixed directly into ReportExporter's body, as if its code were typed straight into the class.