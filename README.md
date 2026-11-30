# AI Builds My Website

A Laravel-based application that helps business owners create website content using AI. Business owners can provide their business details, website and social media links, PDF documents, price lists, and photos. The application processes the available information and uses the Groq API to generate website content.

## Project Overview

The goal of this project is to simplify the process of creating website content for small businesses.

The application collects information from different sources and uses AI to prepare website sections based on the information provided by the business owner.

**Important principle:** AI-generated content should be based on the information provided by the business owner. It should not invent business details. Missing or uncertain information should be identified for the owner's confirmation.

## Technology Stack

- PHP
- Laravel 13
- MySQL
- HTML
- CSS
- JavaScript
- Groq API
- Composer
- Vite
- NPM

## Features

- Enter business name and city.
- Provide a business website URL.
- Provide Instagram and Facebook URLs.
- Provide a Google Business URL.
- Upload business information PDFs.
- Upload price list PDFs.
- Upload multiple business photos.
- Extract text from PDF documents using `smalot/pdfparser`.
- Attempt to fetch and extract text from provided URLs.
- Generate website content using the Groq API.
- Store business information and uploaded file details in MySQL.
- Store uploaded documents and photos in application storage.
- Display business information and uploaded photos in a website template.
- Search for an existing business by name and retrieve its stored information.

## Current Development Status

This project is a working prototype and is still under development.

The AI integration and website template have been implemented. However, saving and displaying generated website content is not yet fully reliable and is still being debugged.

Some PDF text extraction attempts and URL content extraction attempts may also fail depending on the document or source website.

Uploaded photos are stored and displayed in the gallery. AI-based image analysis is not currently implemented.

## Database Structure

The application uses a MySQL database named `ai_website_builder`.

Create this database manually in MySQL before running the migrations.

The following tables are created through Laravel migrations:

- `businesses` – stores business information and extracted URL content.
- `business_files` – stores uploaded file information and extracted PDF text.
- `generated_websites` – stores generated website content associated with a business.

## Installation and Setup

### Prerequisites

- PHP 8.4 or a compatible version supported by the project dependencies.
- Composer
- MySQL
- Node.js and NPM

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
cd YOUR_PROJECT_FOLDER
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Configure the environment

Create your `.env` file using `.env.example` as a reference.

```bash
cp .env.example .env
```

On Windows, you can also copy `.env.example` manually and rename the copy to `.env`.

Configure your MySQL database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_website_builder
DB_USERNAME=root
DB_PASSWORD=
```

Add your Groq API credentials:

```env
GROQ_API_KEY=your_groq_api_key
GROQ_MODEL=openai/gpt-oss-20b
```

Never commit your actual `.env` file or API key to GitHub.

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Run database migrations

First, create the `ai_website_builder` database manually in MySQL.

Then run:

```bash
php artisan migrate
```

### 7. Create the storage link

```bash
php artisan storage:link
```

### 8. Start the frontend development server

```bash
npm run dev
```

### 9. Start the Laravel application

Open another terminal and run:

```bash
php artisan serve
```

Open the local URL displayed in the terminal.

## Additional Commands

If you make changes to Composer autoload configuration or need to regenerate the autoloader:

```bash
composer dump-autoload
```

## Future Improvements

- Improve PDF text extraction and error handling.
- Improve URL content extraction for websites and social media sources.
- Fix generated website content persistence and display.
- Add AI-based business photo analysis.
- Improve website templates and generated content presentation.
- Improve validation and error handling.

## Project Status

This project demonstrates my learning and practical implementation of Laravel, database relationships, file handling, third-party API integration, and AI-based content generation. It is an ongoing project, and I plan to improve its reliability and functionality further.
