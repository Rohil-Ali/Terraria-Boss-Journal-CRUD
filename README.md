# CHT2520 Assignment 1 U2364017 Rohil Ali

---

# Terraria Boss Tracker

## Project Overview

The Terraria Boss Tracker is a Laravel-based web application designed to help players of Terraria keep track of the bosses they have defeated, as well as record information such as the boss’s biome, health and note anything they have discovered. The application follows the MVC design pattern to ensure a clean, organised, and maintainable codebase.

---

## Scenario Explanation

Players of Terraria often face numerous bosses throughout their playthroughs. Keeping track of which bosses have been defeated, where they appear can become cumbersome. This web app acts as a personal boss journal where users can:

* Add a new boss with its details (name, biome, weapon used, health, etc.)
* Edit or delete existing boss entries
* Search for specific bosses by name
* Paginate through the list of bosses for easier navigation

These features make it easier for users to stay organised and stay ontop of their progression in terraria.

---

## The MVC Design Pattern in Laravel

Laravel follows the Model-View-Controller (MVC) pattern, which separates the application’s logic into three main layers:

### 1. Model

The Model represents the data structure of the application. In this project, the `Boss` model interacts with the database table `bosses`. It is responsible for fetching, updating, and deleting records.

**Example:**

```php
// Fetch all bosses
$bosses = Boss::all();

// Find a specific boss by ID
$boss = Boss::find($id);
```

This layer ensures that all database interactions are handled cleanly and consistently through Laravel’s Eloquent ORM.

### 2. View

The View handles the front-end display using Laravel’s Blade templating engine. Each page, such as the boss index, create, and edit forms, is written using reusable Blade components.

**Example:**

```blade
<!-- Parts of Boss Form Component -->
div class="form-group">
    <label for="boss_name">Boss Name:</label>
    <input
      type="text"
      id="boss_name"
      name="boss_name"
      placeholder="Enter the boss name - Letters and periods only"
      value="{{ $boss->boss_name ?? '' }}"
      {{ $method === 'POST' ? 'required' : '' }}
    />

    @error('boss_name')
      <p class='error-messages'>{{ $message }}</p>
    @enderror
  </div>
```

This structure allows dynamic rendering depending on the data passed from the controller. For example, when editing a boss, the form automatically populates with existing values or a element will only appear if data passed from the controller is available.

```blade
@if ($search)
    <h2>Search for "{{ $search }}"</h2>
@endif
```

### 3. Controller

The Controller acts as the middle layer between the model and the view. It retrieves data from the model and passes it to the view, or vice versa.

**Example:**

```php
function store(Request $request)
{
    // validating inputted data from form
    $validatedData = $this->validateBossData($request);
    $boss = new Boss();
    $this->addDataToBoss($boss, $validatedData);
    return redirect('/bosses')->with('Success', 'Boss added to your journal successfully!');
}
```

This method handles adding a new boss entry. It first validates the user input using a helper function, creates a new Boss instance, fills it with the validated data, and finally redirects the user with a success message.

---

## Elements of Good Practice

Several good software development practices were followed throughout the project:

### **Use of Reusable Components**

Blade components were used to maintain consistency and reduce duplication across the project. For instance, a single form component (`boss-form.blade.php`) is shared between both the create and edit pages.

### **Validation for Data Integrity**

Laravel’s validation system ensures only valid data is submitted. For example, the boss name field uses a regex rule to only allow letters and spaces, with a max length of 100 characters:

```php
$request->validate([
    'boss_name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s]+$/'],
]);
```

This prevents invalid inputs, reduces risk of sql injection and maintains data cleanliness.

### **Pagination and Search Functionality**

Pagination improves user experience by limiting the number of entries per page, while search functionality allows users to quickly find specific bosses. Both features were implemented using Eloquent queries and Blade conditions.

### **Clean Code Organization**

By following the MVC pattern, the project maintains a clear separation between logic, presentation, and data. Helper functions and Laravel features were used where appropriate to avoid unnecessary repetition.

### **Alert Messages for User Feedback**

Feedback messages were implemented to inform users whether their actions (such as adding, editing, or deleting a boss) were successful or unsuccessful. These alerts improve interactivity and provide clear communication about the outcome of user actions.

### **Scalability and Flexibility in Design**

Scalability was kept in mind during development. For instance, in (`layout.blade.php`) Laravel’s @props was used to define an optional CSS stylesheet for each page, allowing individual views to have their own styles without breaking the overall structure. This approach makes adding new features or redesigning the website easier to implement.

### **User Experience Considerations**

The user interface was designed to be simple and intuitive. The layout uses clear headings, consistent spacing, and easy navigation links, making the website accessible to both new and experienced players.

---

## References

* Terraria Wiki. (2022). Terraria Bosses. Terraria Wiki. https://terraria.wiki.gg/wiki/Bosses
* A. A. (2024). A Guide to Pagination in Laravel. laravel-news. https://laravel-news.com/laravel-pagination
* A. A. (2024). The ultimate guide to Laravel Validation. laravel-news. https://laravel-news.com/laravel-validation
