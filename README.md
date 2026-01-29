# Majoo Skill Test - Fullstack Developer Project

This repository contains the solution for the Fullstack Developer Test Cases. The project is designed as a microservice architecture consisting of a PHP-based web application (Publisher) and a Go-based background service (Subscriber), communicating via Redis.

## Project Structure

The project is divided into two main directories:

- **`php/`**: A CodeIgniter 4 web application.
  - Acts as the **Publisher**.
  - Handles user interactions and business logic.
  - Publishes activity logs to a Redis channel.

- **`go/`**: A Go (Golang) microservice.
  - Acts as the **Subscriber**.
  - Listens to the Redis channel for new messages.
  - Stores incoming activity logs into a MongoDB database.

## Prerequisites

Ensure you have the following installed on your system:

- **PHP**: Version 8.1 or higher.
- **Go**: Version 1.20 or higher.
- **Redis**: Running instance (default port 6379).
- **MongoDB**: Running instance (default port 27017).
- **Composer**: For managing PHP dependencies.

## Setup and Installation

### 1. PHP Application (Publisher)

Navigate to the `php` directory and set up the application:

```bash
cd php
cp env .env
# Edit .env to match your database and Redis configuration
composer install
```

Run the development server:

```bash
php spark serve
```

### 2. Go Subscriber (Worker)

Navigate to the `go` directory and set up the service:

```bash
cd go
cp .env.example .env
# Edit .env to match your MongoDB and Redis configuration
go mod tidy
```

Run the subscriber service:

```bash
go run main.go
```

## How It Works

1. The **PHP App** generates events (e.g., user actions).
2. These events are published to a **Redis** channel.
3. The **Go Service** subscribes to this channel.
4. Upon receiving a message, the Go service processes it and saves the `ActivityLog` (User ID, Action, Payload, Timestamp) into **MongoDB**.

## Technologies Used

- **CodeIgniter 4** (PHP Framework)
- **Go** (Backend Service)
- **Redis** (Message Broker)
- **MongoDB** (NoSQL Database)
