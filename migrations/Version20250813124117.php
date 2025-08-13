<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250813124117 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE AuditLogs (id INT AUTO_INCREMENT NOT NULL, action VARCHAR(255) DEFAULT NULL, timestamp DATETIME DEFAULT NULL, UserID INT DEFAULT NULL, INDEX IDX_E6F95A0B58746832 (UserID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Customers (id INT AUTO_INCREMENT NOT NULL, customer_name VARCHAR(100) DEFAULT NULL, email VARCHAR(100) DEFAULT NULL, phone VARCHAR(20) DEFAULT NULL, address LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_E0A2CC82E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Employees (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(50) DEFAULT NULL, last_name VARCHAR(50) DEFAULT NULL, email VARCHAR(100) DEFAULT NULL, phone VARCHAR(20) DEFAULT NULL, job_title VARCHAR(50) DEFAULT NULL, department VARCHAR(50) DEFAULT NULL, hire_date DATE DEFAULT NULL, salary NUMERIC(10, 2) DEFAULT NULL, UNIQUE INDEX UNIQ_387341A3E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Leads (id INT AUTO_INCREMENT NOT NULL, lead_source VARCHAR(100) DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, notes LONGTEXT DEFAULT NULL, CustomerID INT DEFAULT NULL, INDEX IDX_D6516A56854CF4BD (CustomerID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Payments (id INT AUTO_INCREMENT NOT NULL, payment_date DATETIME DEFAULT NULL, amount NUMERIC(10, 2) DEFAULT NULL, payment_method SMALLINT DEFAULT 0 NOT NULL, InvoiceID INT DEFAULT NULL, INDEX IDX_9CA4F96484E47E3A (InvoiceID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Payroll (id INT AUTO_INCREMENT NOT NULL, salary NUMERIC(10, 2) DEFAULT NULL, pay_date DATE DEFAULT NULL, EmployeeID INT DEFAULT NULL, INDEX IDX_8622855AC9FD356E (EmployeeID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ProductCategories (id INT AUTO_INCREMENT NOT NULL, category_name VARCHAR(100) DEFAULT NULL, UNIQUE INDEX UNIQ_783160D2D5B80441 (category_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Products (id INT AUTO_INCREMENT NOT NULL, product_name VARCHAR(100) DEFAULT NULL, s_ku VARCHAR(50) DEFAULT NULL, quantity INT DEFAULT NULL, price NUMERIC(10, 2) DEFAULT NULL, CategoryID INT DEFAULT NULL, SupplierID INT DEFAULT NULL, UNIQUE INDEX UNIQ_4ACC380C99488E3C (s_ku), INDEX IDX_4ACC380CE8042869 (CategoryID), INDEX IDX_4ACC380CAB3682CB (SupplierID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Projects (id INT AUTO_INCREMENT NOT NULL, project_name VARCHAR(100) DEFAULT NULL, start_date DATE DEFAULT NULL, end_date DATE DEFAULT NULL, budget NUMERIC(12, 2) DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE PurchaseOrderDetails (id INT AUTO_INCREMENT NOT NULL, quantity INT DEFAULT NULL, unit_price NUMERIC(10, 2) DEFAULT NULL, total NUMERIC(10, 2) DEFAULT NULL, PurchaseOrderID INT DEFAULT NULL, ProductID INT DEFAULT NULL, INDEX IDX_A0EAE4B4A469B62B (PurchaseOrderID), INDEX IDX_A0EAE4B48FE6346E (ProductID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE PurchaseOrders (id INT AUTO_INCREMENT NOT NULL, order_date DATETIME DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, SupplierID INT DEFAULT NULL, INDEX IDX_7114EFB6AB3682CB (SupplierID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE SalesOrderDetails (id INT AUTO_INCREMENT NOT NULL, quantity INT DEFAULT NULL, unit_price NUMERIC(10, 2) DEFAULT NULL, total NUMERIC(10, 2) DEFAULT NULL, OrderID INT DEFAULT NULL, ProductID INT DEFAULT NULL, INDEX IDX_AB038F78EF06D63 (OrderID), INDEX IDX_AB038F788FE6346E (ProductID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE SalesOrders (id INT AUTO_INCREMENT NOT NULL, order_date DATETIME DEFAULT NULL, total_amount NUMERIC(10, 2) DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, CustomerID INT DEFAULT NULL, INDEX IDX_18632A25854CF4BD (CustomerID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE StockMovements (id INT AUTO_INCREMENT NOT NULL, quantity_change INT DEFAULT NULL, movement_type SMALLINT DEFAULT 0 NOT NULL, movement_date DATETIME DEFAULT NULL, ProductID INT DEFAULT NULL, INDEX IDX_16B09E788FE6346E (ProductID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Suppliers (id INT AUTO_INCREMENT NOT NULL, supplier_name VARCHAR(100) DEFAULT NULL, contact_name VARCHAR(100) DEFAULT NULL, contact_email VARCHAR(100) DEFAULT NULL, phone VARCHAR(20) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE SupportTickets (id INT AUTO_INCREMENT NOT NULL, issue_description LONGTEXT DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT NULL, CustomerID INT DEFAULT NULL, INDEX IDX_2756DBC3854CF4BD (CustomerID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE SystemReports (id INT AUTO_INCREMENT NOT NULL, report_name VARCHAR(100) DEFAULT NULL, created_at DATETIME DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Tasks (id INT AUTO_INCREMENT NOT NULL, task_name VARCHAR(255) DEFAULT NULL, start_date DATE DEFAULT NULL, due_date DATE DEFAULT NULL, status SMALLINT DEFAULT 0 NOT NULL, ProjectID INT DEFAULT NULL, AssignedTo INT DEFAULT NULL, INDEX IDX_91994A93D50CC29C (ProjectID), INDEX IDX_91994A9314221227 (AssignedTo), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE UserPermissions (id INT AUTO_INCREMENT NOT NULL, permission_name VARCHAR(100) DEFAULT NULL, RoleID INT DEFAULT NULL, INDEX IDX_E7984BB28400D876 (RoleID), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE UserRoles (id INT AUTO_INCREMENT NOT NULL, role_name VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_D2AABFB2E09C0C92 (role_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE Users (id INT AUTO_INCREMENT NOT NULL, username VARCHAR(50) NOT NULL, password_hash VARCHAR(255) NOT NULL, email VARCHAR(100) NOT NULL, role VARCHAR(50) NOT NULL, created_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_D5428AEDF85E0677 (username), UNIQUE INDEX UNIQ_D5428AEDE7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE budgets (id INT AUTO_INCREMENT NOT NULL, department_id INT DEFAULT NULL, fiscal_year INT DEFAULT NULL, amount NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE expense_reports (id INT AUTO_INCREMENT NOT NULL, employee_id INT DEFAULT NULL, report_date DATE DEFAULT NULL, total_amount NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE invoice_items (id INT AUTO_INCREMENT NOT NULL, invoice_id INT DEFAULT NULL, product_id INT DEFAULT NULL, quantity INT DEFAULT NULL, price NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE invoices (id INT AUTO_INCREMENT NOT NULL, customer_id INT DEFAULT NULL, invoice_number VARCHAR(50) NOT NULL, date DATETIME NOT NULL, total_amount NUMERIC(12, 2) NOT NULL, UNIQUE INDEX UNIQ_6A2F2F952DA68207 (invoice_number), INDEX IDX_6A2F2F959395C3F3 (customer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE vendor_order_details (id INT AUTO_INCREMENT NOT NULL, vendor_order_id INT DEFAULT NULL, product_id INT DEFAULT NULL, quantity INT DEFAULT NULL, price NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE AuditLogs ADD CONSTRAINT FK_E6F95A0B58746832 FOREIGN KEY (UserID) REFERENCES Users (id)');
        $this->addSql('ALTER TABLE Leads ADD CONSTRAINT FK_D6516A56854CF4BD FOREIGN KEY (CustomerID) REFERENCES Customers (id)');
        $this->addSql('ALTER TABLE Payments ADD CONSTRAINT FK_9CA4F96484E47E3A FOREIGN KEY (InvoiceID) REFERENCES invoices (id)');
        $this->addSql('ALTER TABLE Payroll ADD CONSTRAINT FK_8622855AC9FD356E FOREIGN KEY (EmployeeID) REFERENCES Employees (id)');
        $this->addSql('ALTER TABLE Products ADD CONSTRAINT FK_4ACC380CE8042869 FOREIGN KEY (CategoryID) REFERENCES ProductCategories (id)');
        $this->addSql('ALTER TABLE Products ADD CONSTRAINT FK_4ACC380CAB3682CB FOREIGN KEY (SupplierID) REFERENCES Suppliers (id)');
        $this->addSql('ALTER TABLE PurchaseOrderDetails ADD CONSTRAINT FK_A0EAE4B4A469B62B FOREIGN KEY (PurchaseOrderID) REFERENCES PurchaseOrders (id)');
        $this->addSql('ALTER TABLE PurchaseOrderDetails ADD CONSTRAINT FK_A0EAE4B48FE6346E FOREIGN KEY (ProductID) REFERENCES Products (id)');
        $this->addSql('ALTER TABLE PurchaseOrders ADD CONSTRAINT FK_7114EFB6AB3682CB FOREIGN KEY (SupplierID) REFERENCES Suppliers (id)');
        $this->addSql('ALTER TABLE SalesOrderDetails ADD CONSTRAINT FK_AB038F78EF06D63 FOREIGN KEY (OrderID) REFERENCES SalesOrders (id)');
        $this->addSql('ALTER TABLE SalesOrderDetails ADD CONSTRAINT FK_AB038F788FE6346E FOREIGN KEY (ProductID) REFERENCES Products (id)');
        $this->addSql('ALTER TABLE SalesOrders ADD CONSTRAINT FK_18632A25854CF4BD FOREIGN KEY (CustomerID) REFERENCES Customers (id)');
        $this->addSql('ALTER TABLE StockMovements ADD CONSTRAINT FK_16B09E788FE6346E FOREIGN KEY (ProductID) REFERENCES Products (id)');
        $this->addSql('ALTER TABLE SupportTickets ADD CONSTRAINT FK_2756DBC3854CF4BD FOREIGN KEY (CustomerID) REFERENCES Customers (id)');
        $this->addSql('ALTER TABLE Tasks ADD CONSTRAINT FK_91994A93D50CC29C FOREIGN KEY (ProjectID) REFERENCES Projects (id)');
        $this->addSql('ALTER TABLE Tasks ADD CONSTRAINT FK_91994A9314221227 FOREIGN KEY (AssignedTo) REFERENCES Employees (id)');
        $this->addSql('ALTER TABLE UserPermissions ADD CONSTRAINT FK_E7984BB28400D876 FOREIGN KEY (RoleID) REFERENCES UserRoles (id)');
        $this->addSql('ALTER TABLE invoices ADD CONSTRAINT FK_6A2F2F959395C3F3 FOREIGN KEY (customer_id) REFERENCES Customers (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE AuditLogs DROP FOREIGN KEY FK_E6F95A0B58746832');
        $this->addSql('ALTER TABLE Leads DROP FOREIGN KEY FK_D6516A56854CF4BD');
        $this->addSql('ALTER TABLE Payments DROP FOREIGN KEY FK_9CA4F96484E47E3A');
        $this->addSql('ALTER TABLE Payroll DROP FOREIGN KEY FK_8622855AC9FD356E');
        $this->addSql('ALTER TABLE Products DROP FOREIGN KEY FK_4ACC380CE8042869');
        $this->addSql('ALTER TABLE Products DROP FOREIGN KEY FK_4ACC380CAB3682CB');
        $this->addSql('ALTER TABLE PurchaseOrderDetails DROP FOREIGN KEY FK_A0EAE4B4A469B62B');
        $this->addSql('ALTER TABLE PurchaseOrderDetails DROP FOREIGN KEY FK_A0EAE4B48FE6346E');
        $this->addSql('ALTER TABLE PurchaseOrders DROP FOREIGN KEY FK_7114EFB6AB3682CB');
        $this->addSql('ALTER TABLE SalesOrderDetails DROP FOREIGN KEY FK_AB038F78EF06D63');
        $this->addSql('ALTER TABLE SalesOrderDetails DROP FOREIGN KEY FK_AB038F788FE6346E');
        $this->addSql('ALTER TABLE SalesOrders DROP FOREIGN KEY FK_18632A25854CF4BD');
        $this->addSql('ALTER TABLE StockMovements DROP FOREIGN KEY FK_16B09E788FE6346E');
        $this->addSql('ALTER TABLE SupportTickets DROP FOREIGN KEY FK_2756DBC3854CF4BD');
        $this->addSql('ALTER TABLE Tasks DROP FOREIGN KEY FK_91994A93D50CC29C');
        $this->addSql('ALTER TABLE Tasks DROP FOREIGN KEY FK_91994A9314221227');
        $this->addSql('ALTER TABLE UserPermissions DROP FOREIGN KEY FK_E7984BB28400D876');
        $this->addSql('ALTER TABLE invoices DROP FOREIGN KEY FK_6A2F2F959395C3F3');
        $this->addSql('DROP TABLE AuditLogs');
        $this->addSql('DROP TABLE Customers');
        $this->addSql('DROP TABLE Employees');
        $this->addSql('DROP TABLE Leads');
        $this->addSql('DROP TABLE Payments');
        $this->addSql('DROP TABLE Payroll');
        $this->addSql('DROP TABLE ProductCategories');
        $this->addSql('DROP TABLE Products');
        $this->addSql('DROP TABLE Projects');
        $this->addSql('DROP TABLE PurchaseOrderDetails');
        $this->addSql('DROP TABLE PurchaseOrders');
        $this->addSql('DROP TABLE SalesOrderDetails');
        $this->addSql('DROP TABLE SalesOrders');
        $this->addSql('DROP TABLE StockMovements');
        $this->addSql('DROP TABLE Suppliers');
        $this->addSql('DROP TABLE SupportTickets');
        $this->addSql('DROP TABLE SystemReports');
        $this->addSql('DROP TABLE Tasks');
        $this->addSql('DROP TABLE UserPermissions');
        $this->addSql('DROP TABLE UserRoles');
        $this->addSql('DROP TABLE Users');
        $this->addSql('DROP TABLE budgets');
        $this->addSql('DROP TABLE expense_reports');
        $this->addSql('DROP TABLE invoice_items');
        $this->addSql('DROP TABLE invoices');
        $this->addSql('DROP TABLE vendor_order_details');
    }
}
