# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

### Development
- `composer install` - Install PHP dependencies
- `npm install` - Install JavaScript dependencies  
- `npm run dev` - Start Vite development server
- `npm run build` - Build assets for production
- `php artisan serve` - Start Laravel development server

### Testing & Quality
- `./vendor/bin/phpunit` - Run PHPUnit tests
- `./vendor/bin/pint` - Run Laravel Pint code formatter

### Laravel Artisan Commands
- `php artisan migrate` - Run database migrations
- `php artisan make:migration` - Create new migration
- `php artisan tinker` - Interactive REPL
- `php artisan horizon` - Start Laravel Horizon queue worker
- `php artisan telescope:install` - Install Laravel Telescope

## Architecture Overview

This is a Laravel 11 WhatsApp chatbot platform that supports multiple bot types with AI-powered responses.

### Core Bot System
The application uses a factory pattern for bot handlers:
- `BotFactory` - Creates appropriate bot handler instances
- `BaseBotHandler` - Base class with common greeting/farewell logic
- Specialized handlers: `AirportBotHandler`, `RefugeeBotHandler`, `RestaurantBotHandler`

### Key Models & Relationships
- `Bot` - Core bot entity with relationships to flows, users, knowledges, chats, menus, and restaurants
- `Chat` - Message history linked to bots and clients
- `Restaurant` - Bot-specific restaurant data with menu support
- `Refugee` - Refugee-specific data and functionality

### WhatsApp Integration
- `BotService` - Handles WhatsApp message sending with support for text chunking and image attachments
- `WhatsappController` - Main webhook endpoint at `/api/webhook`
- Image processing with markdown parsing and URL prefixing

### AI Integration
- `OpenAi` service using GPT models (configurable per bot)
- Supports model selection and temperature settings
- Chat completion API with system/user message structure

### Laravel Nova Admin
Uses Laravel Nova for admin interface with custom resources, filters, and dashboards.

### Frontend Stack
- Vite build system
- Vue.js 2.6 components
- Tailwind CSS for styling
- Bootstrap integration

### Database
Uses standard Laravel migrations with specialized tables for bots, chats, restaurants, refugees, and related entities.