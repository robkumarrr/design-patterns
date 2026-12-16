# 🎨 Laravel Design Patterns

Welcome to the **Laravel Design Patterns** repository! This project serves as an educational playground and reference guide for implementing object-oriented Design Patterns within a modern PHP and Laravel ecosystem. The concepts here are heavily inspired by the classic book *"Head First Design Patterns"*.

---

## 📑 Table of Contents

- [About This Repository](#-about-this-repository)
- [Getting Started](#-getting-started)
- [Design Patterns Implemented](#-design-patterns-implemented)
- [Book Club Guidelines & Conventions](#-book-club-guidelines--conventions)
  - [Branch Naming Standards](#branch-naming-standards)
  - [Folder Structure Standards](#folder-structure-standards)
  - [Documentation Standards](#documentation-standards)

---

## 📖 About This Repository

This repository aims to bridge the gap between theoretical design patterns and practical, real-world application using the Laravel framework. Instead of a traditional MVC layout, the codebase is modularized by design pattern chapters, making it easy to isolate, study, and test individual concepts.

[⬆ Back to Top](#-table-of-contents)

---

## 🚀 Getting Started

To get this project up and running locally, follow these standard Laravel setup steps:

1. **Clone the repository:**
   ```bash
   git clone <repo-url>
   cd design-patterns
   ```
2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```
3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Run the application:**
   ```bash
   php artisan serve
   npm run dev
   ```

[⬆ Back to Top](#-table-of-contents)

---

## 🧩 Design Patterns Implemented

Each pattern is encapsulated within its own namespace under the `app/` directory and has corresponding routes defined in `routes/web.php`.

### [Chapter 1: Strategy Pattern](app/Chapter1_StrategyPattern)
* **Concept:** Defines a family of algorithms, encapsulates each one, and makes them interchangeable.
* **Example:** SimUDuck (Ducks with interchangeable flying and quacking behaviors).
* **Route:** `/duck`

### [Chapter 2: Observer Pattern](app/Chapter2_ObserverPattern)
* **Concept:** Defines a one-to-many dependency between objects so that when one object changes state, all its dependents are notified.
* **Example:** Weather Station (Central data publisher with multiple display subscribers).
* **Routes:** `/weather`, `/weather/current-conditions`, etc.

### [Chapter 3: Decorator Pattern](app/Chapter3_DecoratorPattern)
* **Concept:** Attaches additional responsibilities to an object dynamically.
* **Example:** Text Formatting (Dynamically adding bold, italic, or custom formats to text).
* **Route:** `/decorator`

### [Chapter 4: Factory Pattern](app/Chapter4_FactoryPattern)
* **Concept:** Defines an interface for creating an object, but lets subclasses decide which class to instantiate.
* **Example:** Pizza Stores (Each `PizzaStore` subclass decides which regional style of pizza to create).
* **Route:** `/pizza`

### [Chapter 5: Singleton Pattern](app/Chapter5_SingletonPattern)
* **Concept:** Ensures a class has only one instance and provides a global point of access to it.
* **Example:** Music Service (Laravel's service container binds `IMusicService` as a singleton, instead of a hand-rolled `getInstance()`).
* **Route:** `/singleton`

### [Chapter 6: Command Pattern](app/Chapter6_CommandPattern)
* **Concept:** Encapsulates a request as an object, letting you parameterize clients with different requests, queue them, and support undo.
* **Example:** Remote Control (Programmable slots for lights and a stereo, with undo and a `NoCommand` null object).
* **Route:** `/remote`

### [Chapter 7: Adapter Pattern](app/Chapter7_AdapterPattern)
* **Concept:** Converts the interface of a class into another interface the client expects, letting classes work together that otherwise couldn't due to incompatible interfaces.
* **Example:** Duck/Turkey (A `TurkeyAdapter` lets a turkey be used anywhere a duck is expected).
* **Route:** `/adapter`

### [Chapter 7: Facade Pattern](app/Chapter7_FacadePattern)
* **Concept:** Provides a unified, simplified interface to a set of interfaces in a subsystem, making the subsystem easier to use.
* **Example:** Home Theater (A `HomeTheaterFacade` turns a dozen calls to the amp, projector, lights, screen, player and popcorn popper into `watchMovie()` and `endMovie()`). Not the same thing as Laravel's `Illuminate\Support\Facades`, which are static proxies to the service container.
* **Route:** `/facade`

### [Chapter 8: Template Method Pattern](app/Chapter8_TemplatePattern)
* **Concept:** Defines the skeleton of an algorithm in a method, deferring some steps to subclasses, so they can redefine certain steps without changing the algorithm's structure.
* **Example:** Caffeine Beverages (`CaffeineBeverage::prepareRecipe()` is a `final` recipe that boils water, brews, pours and adds condiments; `Coffee` and `Tea` fill in `brew()` and `addCondiments()`, and the `customerWantsCondiments()` hook decides whether condiments are added).
* **Route:** `/template`

[⬆ Back to Top](#-table-of-contents)

---

## 🤝 Book Club Guidelines & Conventions

Welcome, book club members! As we read through and implement these patterns together, please adhere to the following conventions to keep our shared repository educational, clean, and organized.

### Branch Naming Standards

Please use the following prefixes when creating a new branch:

- `feat/`: For adding a new design pattern or major feature (e.g., `feat/chapter4-factory-pattern`)
- `fix/`: For bug fixes within existing patterns (e.g., `fix/strategy-duck-behavior`)
- `docs/`: For documentation updates (e.g., `docs/convention-update`)
- `refactor/`: For code refactoring without adding features or fixing bugs (e.g., `refactor/observer-interfaces`)

**Example:** `git checkout -b feat/chapter4-factory-pattern`

### Folder Structure Standards

When adding a new Design Pattern, follow the modular structure used in previous chapters:

1. **Root Namespace:** Create a new directory under `app/` named `ChapterX_PatternName` (e.g., `Chapter4_FactoryPattern`).
2. **Subdirectories:** Inside your chapter folder, organize your classes logically. Common subdirectories include:
   - `Controllers/`: For handling HTTP requests and returning views.
   - `Interfaces/`: For defining contracts (crucial for design patterns!).
   - `Models/`: For concrete implementations of the pattern.
   - `Behaviours/` or `Components/`: If the pattern requires specific isolated logic.
3. **Routing:** Add your demonstration routes to `routes/web.php` in their own chapter group, with a matching URL prefix and route name prefix:
   ```php
   // Chapter 6: Command Pattern
   Route::prefix('remote')->name('remote.')->controller(RemoteController::class)->group(function () {
       Route::get('/', 'index')->name('index');
   });
   ```

### Output Standards

Classes and controllers **return** their output; they never `echo` it. Pattern methods return strings (or data), the caller joins them up, and the controller ends with `return response(...)`, `return view(...)` or `return response()->json(...)`. Don't use `echo`, `print` or output buffering (`ob_start()` / `ob_get_clean()`). Returning keeps everything flowing through Laravel's response, and makes each method easy to test. See Chapter 8 (`/template`) for the reference style.

### Documentation Standards

Clear documentation is the most important part of an educational repository. 

- **Inline Comments:** Use PHPDoc blocks (`/** ... */`) for all classes, interfaces, and methods. Explain *why* a particular pattern is being used in the context of the code.
- **README Updates:** Whenever a new chapter is added, update the [Design Patterns Implemented](#-design-patterns-implemented) section in this `README.md` with a brief summary, the underlying concept, and the route to test it.
- **Commit Messages:** Write descriptive commit messages. A good format is: `[Type] Short description` (e.g., `[feat] Add abstract factory interface`).

[⬆ Back to Top](#-table-of-contents)

---
*Happy Coding!*
