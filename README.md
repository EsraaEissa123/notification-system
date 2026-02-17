# Notification System - Factory Method Pattern

A Laravel-based notification system demonstrating the **Factory Method Design Pattern**. This project provides a flexible and extensible architecture for sending notifications through multiple channels (Email, SMS, and Push Notifications) while keeping client code decoupled from concrete implementations.

## 📋 Overview

This project implements the Factory Method pattern to create different types of notification senders without exposing the instantiation logic to the client code. The system allows seamless switching between notification types while maintaining clean, maintainable code.

## 🎯 Design Pattern: Factory Method

The **Factory Method** is a creational design pattern that provides an interface for creating objects in a superclass, but allows subclasses to alter the type of objects that will be created.

### Benefits
- **Decoupling**: Client code is decoupled from concrete notification sender classes
- **Extensibility**: Easy to add new notification types without modifying existing code
- **Single Responsibility**: Each sender class has a single, well-defined responsibility
- **Open/Closed Principle**: Open for extension, closed for modification

## 🏗️ Architecture

```
┌─────────────────────────────────────┐
│   NotificationSenderFactory         │
│   (Factory)                         │
│   + make(type): NotificationSender  │
└─────────────┬───────────────────────┘
              │ creates
              ▼
┌─────────────────────────────┐
│   NotificationSender        │
│   (Interface)               │
│   + send(message): void     │
└─────────────┬───────────────┘
              │
     ┌────────┴────────┬──────────┐
     │                 │          │
     ▼                 ▼          ▼
┌──────────┐    ┌──────────┐  ┌──────────┐
│  Email   │    │   SMS    │  │   Push   │
│  Sender  │    │  Sender  │  │  Sender  │
└──────────┘    └──────────┘  └──────────┘
```

## 📁 Project Structure

```
app/
├── Notifications/
│   ├── Contracts/
│   │   └── NotificationSender.php       # Interface
│   ├── Senders/
│   │   ├── EmailSender.php              # Email implementation
│   │   ├── SmsSender.php                # SMS implementation
│   │   └── PushSender.php               # Push implementation
│   └── Factories/
│       └── NotificationSenderFactory.php # Factory class
└── Console/
    └── Commands/
        └── SendNotificationCommand.php   # Demo command
```

## 🚀 Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Laravel 12.x

### Setup

1. **Clone or navigate to the project directory**
   ```bash
   cd /home/esraa/notification-system
   ```

2. **Install dependencies** (if not already installed)
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

## 💻 Usage

The system provides an Artisan command to send notifications:

```bash
php artisan notify:send {type} {message}
```

### Examples

**Send an Email notification:**
```bash
php artisan notify:send email "Welcome to our platform!"
```

**Send an SMS notification:**
```bash
php artisan notify:send sms "Your verification code is 123456"
```

**Send a Push notification:**
```bash
php artisan notify:send push "You have a new message"
```

### Expected Output

```
"Email sent: Welcome to our platform!"
Notification processed successfully.
```

## 🔧 Implementation Details

### 1. The Interface

```php
interface NotificationSender
{
    public function send(string $message): void;
}
```

### 2. Concrete Implementations

Each sender implements the `NotificationSender` interface:
- `EmailSender` - Handles email notifications
- `SmsSender` - Handles SMS notifications
- `PushSender` - Handles push notifications

### 3. The Factory

```php
class NotificationSenderFactory
{
    public static function make(string $type): NotificationSender
    {
        return match (strtolower($type)) {
            'email' => new EmailSender(),
            'sms'   => new SmsSender(),
            'push'  => new PushSender(),
            default => throw new InvalidArgumentException("Unknown notification type: {$type}"),
        };
    }
}
```

### 4. Client Code (Decoupled)

```php
// Client doesn't know about concrete classes
$sender = NotificationSenderFactory::make($type);
$sender->send($message);
```

## 🎓 Key Concepts Demonstrated

1. **Polymorphism**: All senders implement the same interface
2. **Factory Pattern**: Centralized object creation
3. **Dependency Inversion**: Client depends on abstraction, not concretions
4. **Single Responsibility**: Each class has one clear purpose
5. **Open/Closed Principle**: Easy to extend with new notification types

## 🔮 Extending the System

To add a new notification type (e.g., Slack):

1. **Create a new sender class**
   ```php
   class SlackSender implements NotificationSender
   {
       public function send(string $message): void
       {
           // Slack-specific implementation
       }
   }
   ```

2. **Update the factory**
   ```php
   return match (strtolower($type)) {
       'email' => new EmailSender(),
       'sms'   => new SmsSender(),
       'push'  => new PushSender(),
       'slack' => new SlackSender(), // Add this line
       default => throw new InvalidArgumentException("Unknown notification type: {$type}"),
   };
   ```

That's it! No changes needed to the client code.

## 🧪 Testing

Test all notification types at once:

```bash
php artisan notify:send email "Test Email" && \
php artisan notify:send sms "Test SMS" && \
php artisan notify:send push "Test Push"
```

## 📝 Notes

- Current implementations use `Log::info()` and `dump()` for demonstration
- In production, integrate with actual services:
  - **Email**: Laravel Mail, SendGrid, Mailgun
  - **SMS**: Twilio, Nexmo, AWS SNS
  - **Push**: Firebase (FCM), OneSignal, Pusher

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Author

Created as a demonstration of the Factory Method design pattern in Laravel.
