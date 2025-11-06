# Blog Application

A full-featured blog application built with PHP, MySQL, HTML, CSS, and JavaScript following MVC architecture.

## Features

### User Authentication & Authorization

- User registration and login
- Session-based authentication
- Password hashing for security
- Authorization checks to ensure users can only edit/delete their own posts

### Blog Management

- Create new blog posts with Markdown editor
- View all blog posts on home page
- Read individual blog posts
- Update own blog posts
- Delete own blog posts
- Optional image support for blog posts

### Frontend Features

- Responsive and modern UI design
- Clean and intuitive user interface
- Markdown editor for blog content (SimpleMDE)
- Pagination for blog listing
- Flash messages for user feedback
- Error handling with user-friendly messages

## Technology Stack

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Architecture**: MVC (Model-View-Controller)
- **Markdown Editor**: SimpleMDE

## Usage

### Register a New User

1. Click "Register" in the navigation
2. Fill in username, email, and password
3. Submit the form
4. You'll be automatically logged in after registration

### Create a Blog Post

1. Login to your account
2. Click "New Post" in the navigation
3. Fill in the title and content (supports Markdown)
4. Optionally add an image URL
5. Click "Publish Post"

### Edit a Blog Post

1. View your blog post
2. Click "Edit" button (only visible for your own posts)
3. Make changes and click "Update Post"

### Delete a Blog Post

1. View your blog post
2. Click "Delete" button (only visible for your own posts)
3. Confirm the deletion

## Error Handling

The application includes comprehensive error handling:

- Database connection errors
- Validation errors
- Authorization errors
- User-friendly error messages
- Error logging for debugging

## License

This project is open source and available for educational purposes.
