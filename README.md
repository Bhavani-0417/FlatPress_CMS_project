# FlatPress – A Lightweight PHP Blog CMS

FlatPress is a simple blog system built with pure PHP, no MySQL. Posts and users are stored as JSON files. Inspired by WordPress' structure.

## Features

- Admin login system
- Create and manage posts
- Flat-file JSON storage
- Clean public homepage and post pages
- No database required

## Login Credentials

- Username: `admin`
- Password: `admin123`

## Setup

1. Clone or download this repo.
2. Place it inside your XAMPP `htdocs/` folder.
3. Run `http://localhost/flatpress/` in your browser.

## Folder Structure

flatpress/
├── index.php                  # List all blog posts
├── post.php                   # View a single post
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── create.php
│   └── edit.php
├── data/
│   ├── posts/                 # Each post is a .json or .md file
│   └── users.json             # Admin credentials
├── includes/
│   ├── auth.php
│   └── functions.php
├── static/
│   ├── style.css
├── README.md

 Features:
✅ Admin login (using file-based JSON user)

✅ Create/Edit/Delete blog posts

✅ Clean frontend UI

✅ Posts saved in data/posts/*.json

✅ Works without MySQL (simpler, portable)


## License

MIT
