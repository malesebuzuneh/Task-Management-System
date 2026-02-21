# Task Management System - Frontend

Modern Next.js frontend for the Task Management System with role-based dashboards.

## Features

- Authentication (Login/Register)
- Role-based dashboards (Admin, Manager, User)
- Task management (CRUD operations)
- Real-time task statistics
- User profile management
- Reports and analytics with charts
- Responsive design with Tailwind CSS

## Installation

```bash
cd frontend
npm install
```

## Configuration

Create `.env.local`:
```
NEXT_PUBLIC_API_URL=http://127.0.0.1:8000/api
```

## Run Development Server

```bash
npm run dev
```

Visit http://localhost:3000

## Default Test Accounts

- Admin: admin@example.com / password
- Manager: manager@example.com / password
- User: user@example.com / password

## Tech Stack

- Next.js 14
- TypeScript
- Tailwind CSS
- Axios
- Recharts
- Lucide Icons
