# Street Bites Food Truck - Menu & Booking System

A full-stack web application for managing a food truck menu and accepting event booking requests. Built with PHP and JSON-based data storage, featuring CRUD operations, form validation, responsive design, and accessibility features.

## Features

### 1. Core CRUD Operations
- **Create**: Add new menu items with name, description, and price
- **Read**: Display menu items publicly on the homepage
- **Update**: Edit existing menu items from the admin dashboard
- **Delete**: Remove menu items with confirmation

### 2. Public Booking Form
- Event booking inquiry form with server-side validation
- Collects: Name, Email, Event Date, Location, Guest Count, Event Details
- Clear, actionable error messages
- Success confirmation message
- Data stored in JSON format

### 3. Responsive Design
- Mobile-first responsive layout
- Tested on mobile (≤600px), tablet (600-768px), and desktop (>768px)
- Flexible grid layout for menu items
- Mobile-optimized table display with data labels
- Touch-friendly button sizes

### 4. Accessibility Features
- **Semantic HTML**: Proper use of `<header>`, `<main>`, `<footer>`, `<section>`, `<article>`, `<fieldset>`, `<legend>`
- **ARIA Labels**: `role`, `aria-label`, `aria-describedby`, `aria-required`, `aria-live`, `aria-atomic`
- **Keyboard Navigation**: Full keyboard support with visible focus indicators
- **Form Accessibility**:
  - All inputs have associated labels
  - Error summary with links to invalid fields
  - Required field indicators
  - Helper text for guidance
  - ARIA live regions for error announcements
- **Color Contrast**: WCAG AA compliant color ratios (4.5:1 for text)
- **Focus Management**: 3px focus ring with 2px offset on all interactive elements

## Project Structure

```
├── index.php              # Public homepage with menu display & booking form
├── admin.php              # Admin dashboard showing all menu items
├── create.php             # Form to add new menu items
├── update.php             # Form to edit existing menu items
├── delete.php             # Confirmation page for item deletion
├── style.css              # Responsive styling with accessibility features
├── .env.example           # Environment variables template
├── .env                   # Environment variables (production settings)
├── Dockerfile             # Docker configuration for Render deployment
├── start.sh               # Startup script for Docker
├── data/
│   ├── menu.json          # Menu items storage
│   └── messages.json      # Booking inquiries storage
└── README.md              # This file
```

## Setup & Installation

### Local Development (XAMPP)

1. **Clone or extract the project**
   ```bash
   # Navigate to htdocs directory
   cd C:\xampp\htdocs
   # Extract or clone project
   ```

2. **Create environment file**
   ```bash
   copy .env.example .env
   ```

3. **Ensure data directory has write permissions**
   ```bash
   # Windows - Right-click > Properties > Security > Edit > Full Control
   # or use command: icacls "data" /grant:r Everyone:F
   ```

4. **Start XAMPP**
   - Start Apache from XAMPP Control Panel
   - Access: `http://localhost/your-project-name`

5. **Access the application**
   - **Public Site**: `http://localhost/your-project-name`
   - **Admin Dashboard**: `http://localhost/your-project-name/admin.php`

### Deployment to Render

1. **Push to GitHub**
   ```bash
   git add .
   git commit -m "Add Docker support for Render deployment"
   git push origin main
   ```

2. **Create Render Service**
   - Go to [render.com](https://render.com)
   - Create a new Web Service
   - Connect your GitHub repository
   - Runtime: Docker
   - Render will auto-detect the Dockerfile
   - Deploy!

3. **Access deployed app**
   - Your app URL: `https://your-app-name.onrender.com`

## Configuration

### Environment Variables (.env)

```env
# Application environment
APP_ENV=production      # local or production
APP_DEBUG=false         # true for debugging
```

### File Permissions

The `data/` directory must be writable:
- **XAMPP**: Typically automatic
- **Render**: Set in Dockerfile (chmod 777)
- **Deployment**: Ensure web server user (www-data) has write access

## Database Schema (JSON Structure)

### menu.json
```json
[
  {
    "name": "Item Name",
    "description": "Item description",
    "price": 12.50
  }
]
```

### messages.json
```json
[
  {
    "date": "2026-04-28 14:30:45",
    "name": "Customer Name",
    "email": "email@example.com",
    "eventDate": "2026-05-15",
    "location": "Street Address",
    "guestCount": 50,
    "message": "Event details and requests"
  }
]
```

## Validation Rules

### Menu Item Form (Create/Update)
- **Name**: Required, minimum 2 characters, maximum 100 characters
- **Description**: Required, minimum 10 characters, maximum 500 characters
- **Price**: Required, positive number, decimal places allowed

### Booking Form (Public)
- **Name**: Required, minimum 2 characters, maximum 100 characters
- **Email**: Required, valid email format
- **Event Date**: Required, date format
- **Location**: Required, maximum 200 characters
- **Guest Count**: Required, positive integer (1-5000)
- **Event Details**: Required, minimum 10 characters, maximum 1000 characters

All validation is performed server-side for security.

## Security Considerations

1. **Input Sanitization**: All user inputs are sanitized with `htmlspecialchars()`
2. **Data Storage**: JSON files are stored in `/data` directory
3. **No Database Passwords**: Flat-file JSON eliminates DB credential exposure
4. **Form Validation**: Server-side validation prevents malicious data
5. **HTTP Headers**: Properly set in PHP headers

## Accessibility Compliance

The application includes:
- ✅ Semantic HTML5 elements
- ✅ ARIA labels and live regions
- ✅ Keyboard navigation support
- ✅ Labeled form inputs
- ✅ Error summaries with focus management
- ✅ Color contrast (WCAG AA)
- ✅ Visible focus indicators (3px ring)
- ✅ Mobile-responsive touch targets

### Testing for Accessibility
- Use keyboard-only navigation (Tab, Shift+Tab, Enter)
- Test with screen readers (NVDA, JAWS)
- Verify color contrast with [WebAIM](https://webaim.org/resources/contrastchecker/)
- Test mobile responsiveness at 320px, 768px, and 1024px widths

## Known Issues

1. **JSON File Conflicts**: If multiple users edit simultaneously, changes may be lost. Consider SQLite or MySQL for production.
2. **No Authentication**: Admin page is publicly accessible. Add authentication before production use.
3. **File Size Limits**: JSON files may have performance issues with 10,000+ entries.

## Recommendations for Production

1. **Add Authentication**: Implement login system for admin area
2. **Database Migration**: Move from JSON to SQLite/MySQL
3. **SSL/HTTPS**: Ensure encrypted connections
4. **Rate Limiting**: Prevent form spam with rate limiting
5. **Email Integration**: Send confirmation emails for bookings
6. **Admin Notification**: Alert admin of new booking requests
7. **Backup Strategy**: Regular backups of data files
8. **Error Logging**: Implement proper error logging

## Technologies Used

- **Backend**: PHP 8.1+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Data Storage**: JSON (flat-file)
- **Containerization**: Docker
- **Hosting**: Render (for deployment)
- **Server**: Apache 2.4+

## Browser Support

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Testing Checklist

- [ ] All CRUD operations work (Create, Read, Update, Delete)
- [ ] Form validation works server-side
- [ ] Responsive design on mobile (320px), tablet (768px), desktop (1024px)
- [ ] Keyboard navigation (Tab through all elements)
- [ ] Focus indicators visible on all interactive elements
- [ ] Form errors display with clear messages
- [ ] ARIA labels announced by screen readers
- [ ] Menu items persist after page refresh
- [ ] Booking messages saved to JSON

## API Endpoints (PHP Pages)

| Page | Method | Purpose |
|------|--------|---------|
| `index.php` | GET | Display public site with menu |
| `index.php` | POST | Submit booking inquiry |
| `admin.php` | GET | Display admin dashboard |
| `create.php` | GET | Show add item form |
| `create.php` | POST | Submit new menu item |
| `update.php` | GET | Show edit form |
| `update.php` | POST | Submit item updates |
| `delete.php` | GET | Show deletion confirmation |
| `delete.php` | POST | Confirm and delete item |

## Support & Documentation

For issues or questions:
1. Check the "Known Issues" section above
2. Verify file permissions on `/data` directory
3. Test locally in XAMPP first
4. Check browser console for JavaScript errors
5. Verify JSON file syntax with an online JSON validator

## License

© 2026 Street Bites Food Truck. All rights reserved.

## Author

Created for PRO 204 Assessment 2 - AIAT SEM-3 2026
