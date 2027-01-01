#!/bin/bash

# Start Laravel backend
echo "Starting Laravel backend on http://127.0.0.1:8000..."
php artisan serve --host=127.0.0.1 --port=8000 > logs/laravel.log 2>&1 &
LARAVEL_PID=$!
echo "Laravel PID: $LARAVEL_PID"

# Wait for Laravel to start
sleep 3

# Start Vite frontend  
echo "Starting Vite frontend on http://localhost:5173..."
npm run dev > logs/vite.log 2>&1 &
VITE_PID=$!
echo "Vite PID: $VITE_PID"

echo ""
echo "================================"
echo "Development servers started!"
echo "================================"
echo "Backend:  http://127.0.0.1:8000"
echo "Frontend: http://localhost:5173"
echo ""
echo "To stop servers, run: kill $LARAVEL_PID $VITE_PID"
echo "Or press Ctrl+C in the terminals"
