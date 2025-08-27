## Real Estate Management System

This project is a full-featured real estate management platform built with Laravel. It allows admins and agents to manage property listings, amenities, facilities, agents, and users. Key features include:

- Admin and agent dashboards with role-based access
- Property CRUD (create, read, update, delete) for agents and admins
- Amenities and facilities management
- Agent registration, profile, and password management
- Property image uploads and multi-image support
- Status toggling for agents and properties
- Responsive UI with Blade templates

### Getting Started

1. Clone the repository and run `composer install`
2. Set up your `.env` file and database
3. Run migrations: `php artisan migrate`
4. Start the development server: `php artisan serve`

### Folder Structure

- `app/Http/Controllers/Backend` - Admin controllers
- `app/Http/Controllers/agent` - Agent controllers
- `resources/views/admin` - Admin views
- `resources/views/agent` - Agent views
- `resources/views/backend/property` - Property management views
