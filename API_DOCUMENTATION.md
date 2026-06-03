# Product E-Commerce API Documentation

Welcome to the **Product E-Commerce API** documentation. This document is designed for frontend developers to easily integrate the backend services into client-side applications.

---

## 1. General Setup & Integration Guidelines

### Base URL
- **Local Development:** `http://localhost:8000/api` or `http://127.0.0.1:8000/api`
- Make sure to prefix all routes listed below with your base URL.

### Authentication
This API uses **Laravel Sanctum** token-based authentication. 
- For public routes, no authorization header is needed.
- For protected routes, you must pass the access token received during login or registration in the headers:
  ```http
  Authorization: Bearer <your_access_token>
  Accept: application/json
  Content-Type: application/json
  ```
- **Note:** Always include `Accept: application/json` in your headers to ensure the API returns validation errors and response messages in JSON format instead of HTML redirects.

---

## 2. Authentication Endpoints

### Register User
Create a new user account and obtain an access token.

- **URL:** `/register`
- **Method:** `POST`
- **Headers:** 
  - `Content-Type: application/json`
  - `Accept: application/json`
- **Request Body:**
  ```json
  {
    "name": "John Doe",
    "email": "johndoe@example.com",
    "age": 25,
    "password": "securepassword123"
  }
  ```
  - `name`: string, required, max 255 chars
  - `email`: string, required, valid email format, unique across users
  - `age`: integer, required, minimum 18, maximum 100
  - `password`: string, required, minimum 8 characters

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "message": "User registered successfully",
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "johndoe@example.com",
        "age": 25,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      },
      "access_token": "1|abcdef123456...",
      "token_type": "Bearer"
    }
    ```
  - **Validation Error (422 Unprocessable Content):**
    ```json
    {
      "message": "Validation error",
      "errors": {
        "email": ["The email has already been taken."],
        "age": ["The age field must be at least 18."]
      }
    }
    ```

---

### Login User
Authenticate an existing user and obtain an access token.

- **URL:** `/login`
- **Method:** `POST`
- **Headers:**
  - `Content-Type: application/json`
  - `Accept: application/json`
- **Request Body:**
  ```json
  {
    "email": "johndoe@example.com",
    "password": "securepassword123"
  }
  ```
  - `email`: string, required, valid email
  - `password`: string, required

- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "message": "Login successful",
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "johndoe@example.com",
        "age": 25,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      },
      "access_token": "2|ghijk789012...",
      "token_type": "Bearer"
    }
    ```
  - **Unauthorized (401 Unauthorized):**
    ```json
    {
      "message": "Invalid login credentials"
    }
    ```
  - **Validation Error (422 Unprocessable Content):**
    ```json
    {
      "message": "Validation error",
      "errors": {
        "email": ["The email field is required."]
      }
    }
    ```

---

### Logout User
Revoke the authenticated user's current session token.

- **URL:** `/logout`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "message": "Logged out successfully"
    }
    ```
  - **Unauthenticated (401 Unauthorized):**
    ```json
    {
      "message": "Unauthenticated."
    }
    ```

---

## 3. Product Endpoints

### List Products (Paginated)
Fetch all products sorted by newest first.

- **URL:** `/products`
- **Method:** `GET`
- **Authentication Required:** No
- **Query Parameters:**
  - `page`: integer, optional (e.g., `/products?page=2`)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "current_page": 1,
      "data": [
        {
          "id": 1,
          "name": "Wireless Headphones",
          "description": "Premium sound cancelling headphones.",
          "price": "99.99",
          "stock": 50,
          "category_id": 3,
          "created_at": "2026-06-01T12:00:00.000000Z",
          "updated_at": "2026-06-01T12:00:00.000000Z"
        }
      ],
      "first_page_url": "http://localhost:8000/api/products?page=1",
      "from": 1,
      "last_page": 1,
      "last_page_url": "http://localhost:8000/api/products?page=1",
      "next_page_url": null,
      "path": "http://localhost:8000/api/products",
      "per_page": 15,
      "prev_page_url": null,
      "to": 1,
      "total": 1
    }
    ```

---

### Search Products
Search products by name or description.

- **URL:** `/products/search`
- **Method:** `GET`
- **Authentication Required:** No
- **Query Parameters:**
  - `query`: string, required (e.g., `/products/search?query=headphones`)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "message": "Search results retrieved successfully",
      "query": "headphones",
      "data": [
        {
          "id": 1,
          "name": "Wireless Headphones",
          "description": "Premium sound cancelling headphones.",
          "price": "99.99",
          "stock": 50,
          "category_id": 3,
          "created_at": "2026-06-01T12:00:00.000000Z",
          "updated_at": "2026-06-01T12:00:00.000000Z"
        }
      ]
    }
    ```
  - **Bad Request (400 Bad Request):**
    ```json
    {
      "message": "Search query is required",
      "data": []
    }
    ```

---

### Get Product Details
Retrieve details of a single product.

- **URL:** `/products/{product_id}`
- **Method:** `GET`
- **Authentication Required:** No
- **Path Parameters:**
  - `product_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "id": 1,
      "name": "Wireless Headphones",
      "description": "Premium sound cancelling headphones.",
      "price": "99.99",
      "stock": 50,
      "category_id": 3,
      "created_at": "2026-06-01T12:00:00.000000Z",
      "updated_at": "2026-06-01T12:00:00.000000Z"
    }
    ```
  - **Not Found (404 Not Found):**
    ```json
    {
      "message": "Record not found."
    }
    ```

---

### Create Product
Add a new product (restricted/admin or authenticated users).

- **URL:** `/products`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "name": "Smart Watch",
    "description": "Fitness tracking smartwatch.",
    "price": 199.99,
    "stock": 30,
    "category_id": 3
  }
  ```
  - `name`: string, required, max 255 chars
  - `description`: string, optional
  - `price`: numeric, required, min 0
  - `stock`: integer, required, min 0
  - `category_id`: integer, required, must exist in categories table

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "message": "Product created successfully",
      "product": {
        "id": 2,
        "name": "Smart Watch",
        "description": "Fitness tracking smartwatch.",
        "price": 199.99,
        "stock": 30,
        "category_id": 3,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

### Update Product
Modify an existing product. Supports both `PUT` and `PATCH`.

- **URL:** `/products/{product_id}`
- **Method:** `PUT` or `PATCH`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "price": 179.99,
    "stock": 25
  }
  ```
  - All fields are optional but must be valid if provided (`name`, `description`, `price`, `stock`, `category_id`).

- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "message": "Product updated successfully",
      "product": {
        "id": 2,
        "name": "Smart Watch",
        "description": "Fitness tracking smartwatch.",
        "price": 179.99,
        "stock": 25,
        "category_id": 3,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

### Delete Product
Delete a product.

- **URL:** `/products/{product_id}`
- **Method:** `DELETE`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "message": "Product deleted successfully"
    }
    ```

---

## 4. Category Endpoints

### List Categories
Get all categories.

- **URL:** `/categories`
- **Method:** `GET`
- **Authentication Required:** No
- **Responses:**
  - **Success (200 OK):**
    ```json
    [
      {
        "id": 3,
        "name": "Electronics",
        "description": "Gadgets, devices, and accessories",
        "created_at": "2026-06-01T12:00:00.000000Z",
        "updated_at": "2026-06-01T12:00:00.000000Z"
      }
    ]
    ```

---

### Get Category Details
Get a single category along with its associated products.

- **URL:** `/categories/{category_id}`
- **Method:** `GET`
- **Authentication Required:** No
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "id": 3,
      "name": "Electronics",
      "description": "Gadgets, devices, and accessories",
      "created_at": "2026-06-01T12:00:00.000000Z",
      "updated_at": "2026-06-01T12:00:00.000000Z",
      "products": [
        {
          "id": 1,
          "name": "Wireless Headphones",
          "description": "Premium sound cancelling headphones.",
          "price": "99.99",
          "stock": 50,
          "category_id": 3,
          "created_at": "2026-06-01T12:00:00.000000Z",
          "updated_at": "2026-06-01T12:00:00.000000Z"
        }
      ]
    }
    ```

---

### Create Category
Add a new category.

- **URL:** `/categories`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "name": "Apparel",
    "description": "Clothing and garments"
  }
  ```
  - `name`: string, required, max 255, must be unique
  - `description`: string, optional

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "message": "Category created successfully",
      "category": {
        "id": 4,
        "name": "Apparel",
        "description": "Clothing and garments",
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

## 5. Shopping Cart Endpoints

### Get Cart
Retrieve the items currently in the user's cart, along with the total counts and total price.

- **URL:** `/cart`
- **Method:** `GET`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "cart": [
        {
          "cart_item_id": 12,
          "product_id": 1,
          "name": "Wireless Headphones",
          "price": "99.99",
          "quantity": 2,
          "total_price": 199.98
        }
      ],
      "meta": {
        "total_items": 2,
        "grand_total": 199.98
      }
    }
    ```

---

### Add Item to Cart
Add a product to the user's shopping cart. If the product is already in the cart, the quantity is incremented by the specified amount.

- **URL:** `/cart`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "product_id": 1,
    "quantity": 2
  }
  ```
  - `product_id`: integer, required, must exist in products
  - `quantity`: integer, required, minimum 1

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "status": "success",
      "message": "Product added to cart successfully",
      "data": {
        "id": 12,
        "user_id": 1,
        "product_id": 1,
        "quantity": 2,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

### Update Cart Quantity
Modify the quantity of a specific item in the cart.

- **URL:** `/cart/{cart_item_id}`
- **Method:** `PUT`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `cart_item_id`: integer, required (corresponds to `cart_item_id` in Get Cart response)
- **Request Body:**
  ```json
  {
    "quantity": 5
  }
  ```
  - `quantity`: integer, required, minimum 1

- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Cart quantity updated successfully",
      "data": {
        "id": 12,
        "user_id": 1,
        "product_id": 1,
        "quantity": 5,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```
  - **Not Found (404 Not Found):**
    ```json
    {
      "status": "error",
      "message": "Cart item not found"
    }
    ```

---

### Remove Item from Cart
Delete a specific product from the cart.

- **URL:** `/cart/{cart_item_id}`
- **Method:** `DELETE`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `cart_item_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Item removed from cart"
    }
    ```

---

### Clear Cart
Remove all items from the user's cart.

- **URL:** `/cart/clear`
- **Method:** `DELETE`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Cart cleared completely"
    }
    ```

---

## 6. Order Endpoints

### Place Order
Create an order using the items in the user's cart. Deducts inventory stock and empties the cart.

- **URL:** `/orders`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "shipping_address": "123 Main St, Apt 4B, Springfield, OR 97477"
  }
  ```
  - `shipping_address`: string, required, max 500 characters

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "status": "success",
      "message": "Order placed successfully!",
      "order": {
        "id": 5,
        "user_id": 1,
        "total_amount": 199.98,
        "shipping_address": "123 Main St, Apt 4B, Springfield, OR 97477",
        "status": "pending",
        "payment_status": "pending",
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z",
        "items": [
          {
            "id": 10,
            "order_id": 5,
            "product_id": 1,
            "quantity": 2,
            "price": "99.99",
            "created_at": "2026-06-03T10:53:39.000000Z",
            "updated_at": "2026-06-03T10:53:39.000000Z",
            "product": {
              "id": 1,
              "name": "Wireless Headphones",
              "price": "99.99"
            }
          }
        ]
      }
    }
    ```
  - **Out of Stock Error (400 Bad Request):**
    ```json
    {
      "status": "error",
      "message": "Not enough stock for item: Wireless Headphones. Only 1 remaining."
    }
    ```
  - **Cart Empty Error (400 Bad Request):**
    ```json
    {
      "status": "error",
      "message": "Your cart is empty"
    }
    ```

---

### Order History
Get list of all orders placed by the current user (newest first).

- **URL:** `/orders`
- **Method:** `GET`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "orders": [
        {
          "id": 5,
          "user_id": 1,
          "total_amount": "199.98",
          "shipping_address": "123 Main St, Apt 4B, Springfield, OR 97477",
          "status": "pending",
          "payment_status": "pending",
          "created_at": "2026-06-03T10:53:39.000000Z",
          "updated_at": "2026-06-03T10:53:39.000000Z"
        }
      ]
    }
    ```

---

### Order Details
Fetch detailed information about a single order including individual items.

- **URL:** `/orders/{order_id}`
- **Method:** `GET`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `order_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "order": {
        "id": 5,
        "user_id": 1,
        "total_amount": "199.98",
        "shipping_address": "123 Main St, Apt 4B, Springfield, OR 97477",
        "status": "pending",
        "payment_status": "pending",
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z",
        "items": [
          {
            "id": 10,
            "order_id": 5,
            "product_id": 1,
            "quantity": 2,
            "price": "99.99",
            "product": {
              "id": 1,
              "name": "Wireless Headphones",
              "price": "99.99"
            }
          }
        ]
      }
    }
    ```

---

### Cancel Order
Cancel a pending order. Restores the product stock inventory levels.

- **URL:** `/orders/{order_id}/cancel`
- **Method:** `PUT`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `order_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Order cancelled successfully. Stock inventory restored."
    }
    ```
  - **Failed (400 Bad Request):** (e.g., order is already processed/completed)
    ```json
    {
      "status": "error",
      "message": "Order cannot be cancelled because it is already marked as: completed"
    }
    ```

---

## 7. Address Endpoints

### List Addresses
Get all saved addresses for the authenticated user.

- **URL:** `/addresses`
- **Method:** `GET`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "addresses": [
        {
          "id": 1,
          "user_id": 1,
          "street": "123 Main St",
          "city": "Springfield",
          "state": "OR",
          "zip": "97477",
          "country": "USA",
          "created_at": "2026-06-03T10:53:39.000000Z",
          "updated_at": "2026-06-03T10:53:39.000000Z"
        }
      ]
    }
    ```

---

### Save Address
Create a new address for the authenticated user.

- **URL:** `/addresses`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "street": "123 Main St",
    "city": "Springfield",
    "state": "OR",
    "zip": "97477",
    "country": "USA"
  }
  ```
  - `street`: string, required, max 255 chars
  - `city`: string, required, max 255 chars
  - `state`: string, required, max 255 chars
  - `zip`: string, required, max 20 chars
  - `country`: string, required, max 255 chars

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "status": "success",
      "message": "Address added successfully",
      "address": {
        "id": 1,
        "user_id": 1,
        "street": "123 Main St",
        "city": "Springfield",
        "state": "OR",
        "zip": "97477",
        "country": "USA",
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

## 8. User Profile Endpoints

### Get Profile
Retrieve details of the authenticated user.

- **URL:** `/profile`
- **Method:** `GET`
- **Authentication Required:** Yes (Bearer Token)
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "johndoe@example.com",
        "age": 25,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

### Update Profile
Update current user profile information.

- **URL:** `/profile`
- **Method:** `PUT`
- **Authentication Required:** Yes (Bearer Token)
- **Request Body:**
  ```json
  {
    "name": "Johnathan Doe",
    "email": "john.doe.new@example.com",
    "password": "newSecurePassword123"
  }
  ```
  - All fields are optional but must be valid if passed.
  - `name`: string, max 255 chars
  - `email`: string, valid email format, unique among other users
  - `password`: string, minimum 8 characters

- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Profile updated successfully",
      "user": {
        "id": 1,
        "name": "Johnathan Doe",
        "email": "john.doe.new@example.com",
        "age": 25,
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z"
      }
    }
    ```

---

## 9. Review Endpoints

### List Product Reviews
Get all reviews for a specific product.

- **URL:** `/products/{product_id}/reviews`
- **Method:** `GET`
- **Authentication Required:** No
- **Path Parameters:**
  - `product_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "reviews": [
        {
          "id": 1,
          "user_id": 1,
          "product_id": 1,
          "rating": 5,
          "comment": "Excellent quality wireless headphones!",
          "created_at": "2026-06-03T10:53:39.000000Z",
          "updated_at": "2026-06-03T10:53:39.000000Z",
          "user": {
            "id": 1,
            "name": "John Doe"
          }
        }
      ]
    }
    ```

---

### Add Product Review
Add a review and rating (1 to 5 stars) for a product. A user can only review a product once.

- **URL:** `/products/{product_id}/reviews`
- **Method:** `POST`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `product_id`: integer, required
- **Request Body:**
  ```json
  {
    "rating": 5,
    "comment": "Amazing sound, highly recommended!"
  }
  ```
  - `rating`: integer, required, minimum 1, maximum 5
  - `comment`: string, optional, maximum 1000 characters

- **Responses:**
  - **Success (201 Created):**
    ```json
    {
      "status": "success",
      "message": "Review added successfully",
      "review": {
        "id": 2,
        "user_id": 1,
        "product_id": 1,
        "rating": 5,
        "comment": "Amazing sound, highly recommended!",
        "created_at": "2026-06-03T10:53:39.000000Z",
        "updated_at": "2026-06-03T10:53:39.000000Z",
        "user": {
          "id": 1,
          "name": "John Doe"
        }
      }
    }
    ```
  - **Already Reviewed (400 Bad Request):**
    ```json
    {
      "status": "error",
      "message": "You have already left a review for this product."
    }
    ```

---

### Delete Review
Delete an existing review (must be the owner of the review).

- **URL:** `/reviews/{review_id}`
- **Method:** `DELETE`
- **Authentication Required:** Yes (Bearer Token)
- **Path Parameters:**
  - `review_id`: integer, required
- **Responses:**
  - **Success (200 OK):**
    ```json
    {
      "status": "success",
      "message": "Review deleted successfully"
    }
    ```
  - **Forbidden (403 Forbidden):**
    ```json
    {
      "status": "error",
      "message": "You are not authorized to delete this review."
    }
    ```
  - **Not Found (404 Not Found):**
    ```json
    {
      "status": "error",
      "message": "Review not found"
    }
    ```
