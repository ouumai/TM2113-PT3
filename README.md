# Canvas Totebag Office System

A PHP MVC web management system enhanced with Bootstrap 5.3 client-side UX features. Built progressively on top of the custom MVC backend and MySQL CRUD foundation from previous phases, this version focuses on polishing user interactions with client-side validation, image previews, and real-time action feedback across all core modules.

## UX Enhancements (PT3)

All five core entities (`Products`, `Customers`, `Staffs`, `Orders`, and `Order Details`) are upgraded with standardized Bootstrap 5.3 features and clean URL routing:

* **Form Validation:** Native Bootstrap 5 validation (`needs-validation`, `was-validated`, `invalid-feedback`) to reject invalid inputs in the browser before reaching PHP.
* **Modal Image Viewer:** Interactive Bootstrap modal that displays product images directly from the Products table.
* **Flash Toast Notifications:** Session-based Bootstrap toast alerts (`text-bg-*`) confirming create, update, and delete operations.
* **Clean URL Routing:** Standardized navigation and form actions across all controllers without `index.php?url=` query strings.

## Core Modules

* **Products:** Full CRUD management, form validation, image preview modal, and flash toasts.
* **Customers:** Maintain customer records with client-side validation and flash toasts.
* **Staffs:** Administer staff profiles with client-side validation and flash toasts.
* **Orders & Order Details:** Process customer orders, manage line items, generate invoices, and display action feedback via flash toasts.

## Architecture & Project Structure

Built around a custom Model-View-Controller (MVC) pattern to separate business logic, data access, and presentation:

```text
controllers/   # Request handling, flash messaging, and application logic
core/          # Base classes, routing, and PDO database connection
images/        # Product and system media assets
models/        # Database queries using PDO prepared statements
views/         # Bootstrap 5.3 UI templates with validation, modals, and toasts
index.php      # Application entry point
