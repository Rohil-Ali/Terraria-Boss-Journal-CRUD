# Terraria Boss Tracker Journal

**Module:** CHT2520 – Advanced Web Programming  
**Assignment:** Assignment 2  

---

## Project Overview

This project is an extension of Assignment 1. The application is inspired by the game *Terraria* and allows players to maintain a personal boss journal. Each user can track bosses they have encountered, record whether a boss has been defeated, mark favourites, assign a difficulty rating, and store personal notes.

The aim of Assignment 2 was not to create a fully complete commercial application, but to demonstrate an understanding of **advanced web development technologies, tools, and techniques**. The original application has therefore been extended with authentication and authorisation, improved relational database design, advanced filtering logic, responsive styling, and selective use of a JavaScript framework to enhance the user experience.

This README documents the additional features implemented for Assignment 2 and critically analyses the tools and approaches used from a developer’s perspective.

---

## Technologies Used

* **Laravel 11/12**

  * Blade templating
  * Controllers and routing
  * Eloquent ORM
  * Migrations and seeders
* **Database**

  * MySQL
  * Normalised relational schema
* **CSS**

  * Custom vanilla CSS
  * Responsive design using media queries
* **JavaScript**

  * React (used selectively for the dashboard page)
* **Vite**

  * Asset bundling for JavaScript and CSS

---

## Installation and Running the Project

### Requirements

* PHP 8.2 or higher
* Composer
* Node.js and npm
* MySQL

### Backend Setup

1. **Install PHP dependencies**

   ```bash
   composer install
   ```

2. **Create environment file and generate application key**

   ```bash
   php artisan key:generate
   ```

3. **Configure the database**

   Update the `.env` file with your database credentials. Example using MySQL:

   ```env
   DB_CONNECTION=mysql
   DB_DATABASE=assignment2
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run migrations and seeders**

   ```bash
   php artisan migrate --seed
   ```

5. **Start the Laravel development server**

   ```bash
   php artisan serve
   ```

---

### Frontend Setup (React and Vite)

The dashboard page uses React and is bundled using Vite. Due to the limitations of GitHub Codespaces, the standard Vite development server (`npm run dev`) is not always reliable.

To start the frontend in Codespaces:

```bash
npm install
npm run build -- --watch
```

This approach generates the required Vite assets while continuing to watch for changes, allowing the React dashboard to function correctly within the Codespaces environment.

---

### Codespaces Rendering Notes

When running the project inside GitHub Codespaces, there are occasional rendering issues related to asset loading and proxy timing:

* React dashboard elements may not appear immediately on first page load.
* The background image may occasionally fail to render.
* These issues occur because Laravel and Vite assets can be served before the Codespaces proxy fully resolves the build output.

**Workaround:**
Refreshing the page once resolves the issue in all observed cases. This does not affect application functionality and does not occur in a production build.

---

### Test Login Accounts

The database seeders create two test accounts for marking and demonstration purposes.

**Admin account**

* Email: `admin@email.com`
* Password: `adminpass`

This account has admin privileges and can manage the global boss catalogue.

**Standard user account**

* Email: `test@email.com`
* Password: `password`

This account represents a normal user and can manage personal journal entries only.

---

## Core Application Functionality

* User registration, login, and logout
* Global list of Terraria bosses visible to all users
* User-specific boss journal entries stored via a pivot table
* Boss detail pages for creating and updating journal data
* Filtering by defeated status, difficulty, and favourites
* Admin-only management of global boss data

---

## Additional Features Implemented for Assignment 2

### 1. Authentication and Authorisation

**Description**
Laravel’s built-in authentication system was implemented to manage user accounts. Authorisation was added using Gates to restrict certain actions to admin users only.

**Where it is used**

* Admin-only routes for creating, editing, and deleting bosses
* Conditional UI rendering in Blade templates

**Code Example**

```blade
@can('admin-only')
  <a href="/bosses/create">Add Boss</a>
@endcan
```

**Critical Analysis**
Laravel Gates were chosen due to their simplicity and readability. They solve the problem of preventing unauthorised access to global data while keeping logic centralised. A limitation of this approach is scalability, as more complex role hierarchies may benefit from policies or a dedicated permissions system.

---

### 2. Relational Database Design and Pivot Tables

**Description**
The database design separates global boss data from user-specific journal data. Bosses are stored once, while journal information is stored in a pivot table linking users and bosses.

**Pivot table fields include**

* defeated
* favourite
* difficulty_rating
* notes

**Code Example**

```php
$user->bosses()->syncWithoutDetaching([
    $bossId => [
        'defeated' => $request->boolean('defeated'),
        'favourite' => $request->boolean('favourite'),
        'difficulty_rating' => $request->input('difficulty_rating'),
        'notes' => $request->input('notes'),
    ]
]);
```

**Critical Analysis**
Using a pivot table is the correct relational approach because journal data belongs to the relationship between a user and a boss. This avoids data duplication and keeps the database normalised. The main limitation is increased query complexity when filtering based on pivot data.

---

### 3. Advanced Filtering Using Eloquent Relationships

**Description**
The boss list supports filtering by defeated status, difficulty, and favourites. The filtering logic correctly handles bosses that do not yet have a journal entry.

**Code Example**

```php
$query->whereDoesntHave('users', function ($uq) {
    $uq->where('users.id', auth()->id());
})
->orWhereHas('users', function ($uq) {
    $uq->where('users.id', auth()->id())
       ->where('boss_user.defeated', false);
});
```

**Critical Analysis**
This approach ensures that bosses with no journal entry are treated as not defeated. While effective, the logic is more complex than basic queries and could be refactored into query scopes for improved readability in larger applications.

---

### 4. Responsive Design and Custom CSS Styling

**Description**
The application is styled using custom CSS rather than a full CSS framework. Reusable components such as navigation bars, buttons, and content containers provide visual consistency.

**Techniques used**

* Media queries for smaller screen sizes
* Flexbox and grid layouts
* Reusable CSS components

**Critical Analysis**
Custom CSS was chosen to maintain full control over the visual design and avoid conflicts with global styles. While frameworks can speed up development, custom styling better suited the scope and learning objectives of this project.

---

### 5. JavaScript Framework Usage (React Dashboard)

**Description**
React is used on the dashboard page to display user statistics dynamically, including animated progress indicators and favourite boss cards.

**Critical Analysis**
React was chosen for its component-based structure and ease of managing dynamic UI state. It solves the problem of complex DOM manipulation and improves user feedback through animations. The main limitation is additional build tooling, which was mitigated by isolating React usage to a single page.

---

### 6. Good Coding Practices and Separation of Concerns

**Description**
Care was taken to follow good coding practices throughout the application. Logic related to data querying and aggregation was moved out of controllers and into model methods where appropriate, following the principle of keeping controllers lightweight.

**Code Example**

```php
public function defeatedBossesCount(): int
{
    return $this->bosses()
        ->wherePivot('defeated', true)
        ->count();
}

public function favouriteBosses(int $limit = 3)
{
    return $this->bosses()
        ->wherePivot('favourite', true)
        ->limit($limit)
        ->get();
}
```

**Critical Analysis**
This approach improves readability, reduces duplication, and makes the code easier to maintain. A potential limitation is that models can become large in complex systems, but for the scope of this project the approach is appropriate.

---

### 7. Custom Middleware for Authentication Feedback

**Description**
A custom middleware class was created to handle authentication checks while also providing meaningful feedback to the user.

**Code Example**

```php
class AuthWithMessage
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'You must be logged in to access that page.');
        }

        return $next($request);
    }
}
```

**Critical Analysis**
This middleware improves user experience by clearly explaining why access was denied. It also centralises authentication logic, reducing duplication across controllers.

---

## Testing Approach

Testing was carried out through manual functional testing, including:

* Authentication and role-based access
* Journal entry creation and updates
* Filtering logic for bosses with and without journal entries
* Admin-only functionality visibility

Automated tests could be added in the future using Laravel feature tests.

---

## Limitations and Future Improvements

* Boss images are intentionally not implemented to avoid implementing a full asset upload and storage system.
* Filtering logic could be refactored into query scopes for improved readability.
* Automated testing could improve long-term maintainability.
* The dashboard could be extended with additional data visualisation.

---

## Conclusion

This project successfully extends the Assignment 1 application by implementing advanced Laravel features, improved relational database design, authentication and authorisation, relationship-aware filtering, responsive styling, and JavaScript-driven interactivity. The application demonstrates a solid understanding of modern web development practices while remaining focused on the learning objectives of the module.

---

## References

* Terraria Wiki. (2022). Terraria Bosses. Terraria Wiki. https://terraria.wiki.gg/wiki/Bosses
* SVG Repo. (n.d.). vector icons. SVG Repo. https://www.svgrepo.com/vectors
* Laravel. (n.d.). Authentication — Laravel 12.x Documentation. Laravel. https://laravel.com/docs/12.x/authentication
* React. (n.d.). Learn React. React. https://react.dev/learn