# Laravel 12 E-commerce Store

A modern, fully functional e-commerce website built with **Laravel 12**, **Tailwind CSS**, and **Alpine.js**. Perfect for learning and demonstrating e-commerce functionality.

## 🚀 Features

### Customer Features
- **Product Browsing**: Browse and search products with filtering options
- **Shopping Cart**: Add/remove items, update quantities
- **User Authentication**: Register, login, and profile management
- **Checkout Process**: Complete order placement with customer information
- **Order History**: View past orders and track status
- **Responsive Design**: Mobile-friendly interface

### Admin Features
- **Admin Dashboard**: Overview of orders, products, and revenue
- **Product Management**: Add, edit, and delete products
- **Order Management**: View and update order statuses
- **Inventory Tracking**: Monitor stock levels and low-stock alerts
- **Sales Analytics**: Basic sales reporting

### Technical Features
- **Laravel 12**: Latest Laravel framework
- **Role-Based Access Control**: Admin and customer roles
- **Session Management**: Cart persistence
- **Image Upload**: Product image management
- **Form Validation**: Client and server-side validation
- **Security**: CSRF protection, password hashing
- **Responsive UI**: Tailwind CSS styling

## 🛠️ Technology Stack

- **Backend**: Laravel 12
- **Frontend**: Blade templates, Tailwind CSS, Alpine.js
- **Database**: PostgreSQL (configurable)
- **Authentication**: Laravel Breeze/Jetstream ready
- **Payments**: Stripe integration ready (demo mode included)
- **Storage**: Local file storage (S3 compatible)
- **Development**: Vite for asset compilation

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js 16+ and npm
- PostgreSQL or MySQL
- Web server (Apache/Nginx)

## ⚡ Quick Setup

### 1. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 2. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Database Setup
```bash
# Create database
# Update .env with your database credentials

# Run migrations and seeders
php artisan migrate --seed
```

### 4. Asset Compilation
```bash
# Build assets for development
npm run dev

# Or for production
npm run build
```

### 5. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your application.

## 🔧 Configuration

### Database Configuration
Update your `.env` file:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ecommerce_db
DB_USERNAME=postgres
DB_PASSWORD=password
```

### Payment Configuration (Optional)
For Stripe integration, add your keys to `.env`:
```env
STRIPE_KEY=pk_test_your_publishable_key
STRIPE_SECRET=sk_test_your_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
```

### File Storage
By default, files are stored locally in `storage/app/public`. To use AWS S3:
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket
```

## 👥 Default Users

After running seeders, you can use these accounts:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Customer Account:**
- Email: `user@example.com`
- Password: `password`

## 🛍️ Using the Store

### For Customers
1. **Browse Products**: Visit `/products` to see all items
2. **Add to Cart**: Click "Add to Cart" on any product
3. **Manage Cart**: Update quantities or remove items
4. **Checkout**: Login/register and complete the checkout process
5. **View Orders**: Track your order history

### For Admins
1. **Access Admin**: Login with admin account → Dashboard
2. **Manage Products**: Add, edit, or delete products
3. **Handle Orders**: View and update order statuses
4. **Monitor Sales**: Check analytics and revenue

## 📁 Project Structure

```
ecommerce-store/
├── app/
│   ├── Http/Controllers/
│   │   ├── ShopController.php      # Shopping functionality
│   │   ├── OrderController.php     # Order processing
│   │   └── AdminController.php     # Admin dashboard
│   └── Models/
│       ├── User.php                # User model with roles
│       ├── Product.php             # Product model
│       ├── Order.php               # Order model
│       └── OrderItem.php           # Order items
├── database/
│   ├── migrations/                 # Database schema
│   └── seeders/                    # Sample data
├── resources/
│   ├── views/
│   │   ├── layouts/app.blade.php   # Main layout
│   │   ├── shop/                   # Customer views
│   │   └── admin/                  # Admin views
│   ├── css/app.css                 # Tailwind styles
│   └── js/app.js                   # JavaScript
└── routes/web.php                  # Route definitions
```

## 🔐 Security Features

- **Authentication**: Secure user authentication
- **CSRF Protection**: All forms protected against CSRF
- **Password Hashing**: Passwords stored securely
- **Role Authorization**: Admin routes protected by middleware
- **Input Validation**: Server-side validation on all forms
- **SQL Injection Protection**: Eloquent ORM prevents SQL injection

## 🎨 Customization

### Styling
- Modify `resources/css/app.css` for custom styles
- Update `tailwind.config.js` for Tailwind configuration
- Replace colors and fonts in `tailwind.config.js`

### Functionality
- Add new product categories
- Implement payment processing
- Add email notifications
- Integrate shipping APIs
- Add product reviews and ratings

## 🚀 Deployment

### Local Development
```bash
php artisan serve
npm run dev
```

### Production Deployment
1. **Server Requirements**: PHP 8.1+, Composer, Node.js
2. **Configure Environment**: Update `.env` for production
3. **Optimize Assets**: `npm run build && php artisan optimize`
4. **Database Setup**: Run migrations on production database
5. **File Permissions**: Ensure storage and cache directories are writable

### Recommended Hosting
- **Laravel Forge**: Simplified Laravel deployment
- **DigitalOcean**: VPS hosting with Laravel support
- **Railway**: Easy cloud deployment
- **Heroku**: Platform-as-a-service deployment

## 📚 API Endpoints

The application includes several API-friendly endpoints:
- `GET /api/products` - List all products
- `POST /api/cart/add` - Add item to cart
- `GET /api/orders/{id}` - Get order details

## 🧪 Testing

Run tests to ensure everything works:
```bash
# Run PHP tests
php artisan test

# Run JavaScript tests
npm run test
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 🆘 Support

If you encounter any issues:

1. Check the Laravel documentation: https://laravel.com/docs
2. Review the code comments and examples
3. Test with the provided seeders and demo data
4. Verify your environment matches the requirements

## 🎯 Future Enhancements

- **Payment Integration**: Full Stripe/PayPal implementation
- **Email Notifications**: Order confirmations and updates
- **Advanced Search**: Full-text search and filtering
- **Inventory Management**: Low-stock alerts and reordering
- **Multi-currency Support**: International commerce features
- **Mobile App**: API for mobile application
- **Analytics Dashboard**: Advanced sales reporting
- **Inventory Management**: Stock tracking and alerts

---

**Happy Coding!** 🚀

Built with ❤️ using Laravel 12 and modern web technologies.