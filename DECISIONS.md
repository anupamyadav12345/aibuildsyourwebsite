# Project Decisions – AI Builds My Website

This document explains some of the important technical decisions made while developing the AI Builds My Website application.

## 1. Why Laravel?

Laravel was selected as the backend framework because it provides a structured approach to web application development.

It offers features such as:

- Routing
- Controllers
- Models and Eloquent ORM
- Database migrations
- Request validation
- File storage
- Service classes

I wanted to understand how a real-world Laravel application is structured and how its different components work together.

## 2. Why MySQL?

MySQL was selected as the database because the application works with structured business information and relationships between different records.

The application uses three main tables:

- `businesses`
- `business_files`
- `generated_websites`

Laravel migrations were used to create these tables, while the main database was created manually in MySQL.

The database relationships help associate uploaded files and generated website content with their respective business records.

## 3. Why Groq API?

Initially, I tried using the Gemini API. However, I encountered a permission-denied error. I also noticed another developer experiencing a similar issue.

I decided to switch to the Groq API so that I could continue implementing the AI content generation functionality.

The application uses Groq to generate website content from the available business information.

## 4. Why PDF Text Extraction?

Business owners may already have information about their business in PDF documents, brochures, or price lists.

Instead of requiring them to enter all the information manually, the application attempts to extract text from uploaded PDF documents.

The `smalot/pdfparser` library is used for PDF text extraction.

## 5. Why Store Uploaded Photos?

Business photos help make a website more relevant to the business.

Uploaded photos are stored in application storage and displayed in the website gallery.

AI-based image analysis was considered as a possible improvement, but it is not currently implemented.

## 6. Why Fetch Content from URLs?

Business owners may already have information available on their websites and social media pages.

The application stores the provided URLs and attempts to retrieve and extract their webpage content so that it can be used during AI content generation.

However, some websites and social media platforms restrict automated access, so content extraction is not guaranteed.

## 7. AI Content Generation Principle

The application is designed around an important principle: generated content should be based on the information supplied by the business owner.

The AI should not invent business facts, services, contact information, or prices.

If some information is missing or uncertain, it should be identified for the business owner's confirmation.

## 8. Current Limitations

During development, I encountered some issues:

- PDF text extraction does not work successfully for every document.
- Some websites restrict automated content extraction.
- Generated website content is not yet being saved or displayed reliably in every case.
- AI-based photo analysis is not implemented.

These are areas I plan to investigate and improve.

## 9. Future Improvements

- Improve PDF extraction and URL processing.
- Improve generated content storage and rendering.
- Add AI-based image analysis.
- Improve error handling and validation.
- Improve the generated website templates.

## 10. Development Learning

While building this application, I learned about Laravel migrations, Eloquent relationships, singular and plural naming conventions, file storage, service classes, and third-party API integration.

One important lesson was to understand database relationships and how Laravel handles models and table names while developing each part of the application, rather than blindly running every migration without understanding the structure.

This project is still a work in progress, and I intend to continue improving it.