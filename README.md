# Order Management System

A Laravel web application for managing customer orders and tracking their status. This project was developed as a practical exercise in building a database-backed web application with PHP and Laravel.

## Overview

The application provides an order-management workflow with functionality for creating and reviewing orders, updating their status, archiving records, and restoring archived orders. It also includes a public invoice lookup flow and support for attaching photo evidence to an order.

## Features

- User authentication.
- Create and list orders.
- Track and change order statuses.
- Archive and restore orders.
- Search for an invoice through a public lookup flow.
- Attach photo evidence to an order.

## Tech Stack

- PHP
- Laravel
- Blade
- Eloquent ORM
- SQL database

## Getting Started

### Requirements

- PHP version compatible with the Laravel version in `composer.json`
- Composer
- Node.js and npm (if compiling frontend assets)
- A supported SQL database

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/Leonoro1821/evidencia2.git
   cd evidencia2
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Create the environment file:
   ```bash
   cp .env.example .env
   ```
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Configure the database connection in `.env`.
6. Run migrations:
   ```bash
   php artisan migrate
   ```
7. Start the development server:
   ```bash
   php artisan serve
   ```

Open the local URL printed by Artisan in your browser.

## Main Concepts Demonstrated

- MVC application structure.
- Routing and controller-based request handling.
- Database persistence with Eloquent.
- Form validation and status workflows.
- File uploads and record lifecycle management.

## Security and Production Notes

This repository is a learning project, not a production-ready order platform. Before deployment, review authorization and ownership checks for every order action, restrict access to customer and invoice data, validate and safely store uploaded files, and add automated tests for authentication and permissions.

## Future Improvements

- Add Laravel policies to enforce order ownership and role permissions.
- Add feature tests for order creation, updates, archiving, and restoration.
- Add pagination, filtering, and search to the order list.
- Document the database schema and representative screenshots.
