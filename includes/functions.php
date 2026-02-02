<?php
/**
 * GENERAL HELPER FUNCTIONS
 * Purpose: Contains formatting and validation logic used throughout the system.
 * 
 * VIVA EXPLANATION:
 * 1. Functions help keep the code DRY (Don't Repeat Yourself).
 * 2. Validation functions ensure data integrity before database entry.
 * 3. Formatting functions ensure a professional and consistent UI for things like currency and badges.
 */

// Validate Price
// Ensures the user entered a positive number for the asset price.
function validatePriceNPR($price)
{
    return is_numeric($price) && $price >= 0;
}

// Validate Stock Quantity
// Ensures the stock count is a non-negative whole number.
function validateStockQuantity($quantity)
{
    if (!is_numeric($quantity))
        return false;
    if (intval($quantity) != $quantity)
        return false;
    return $quantity >= 0;
}

// Calculate Stock Status
// Decides if an item should be labeled 'In Stock' or 'Out of Stock'.
function calculateStockStatus($quantity)
{
    return ($quantity > 0) ? 'In Stock' : 'Out of Stock';
}

// Format Currency to NPR
// VIVA: Standardizes currency display using 'number_format' for commas and decimals.
function formatCurrencyNPR($amount)
{
    return 'Rs. ' . number_format($amount, 2);
}

// Get Badge Color Class
// VIVA: Returns the UI color logic (Green for success/stock, Red for danger/out).
function getStockStatusClass($status)
{
    return ($status === 'In Stock') ? 'badge-success' : 'badge-danger';
}
?>