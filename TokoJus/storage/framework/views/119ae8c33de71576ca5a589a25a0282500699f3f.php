<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JuiceFresh</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🍹</text></svg>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #FF6B6B;
            --secondary: #FF8E53;
            --accent: #4ECDC4;
            --dark: #2C3E50;
            --light: #F8F9FA;
            --success: #2ECC71;
            --warning: #F39C12;
            --sidebar: #2C3E50;
            --sidebar-hover: #34495E;
        }

        body {
            background: #f5f7fa;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            color: white;
            height: 100vh;
            position: fixed;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-header i {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .menu-item:hover, .menu-item.active {
            background: var(--sidebar-hover);
            color: white;
            border-left-color: var(--primary);
        }

        .menu-item i {
            width: 20px;
            text-align: center;
        }

        .menu-badge {
            background: var(--primary);
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: auto;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        /* Top Bar */
        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--light);
            border-radius: 50px;
            padding: 10px 20px;
            width: 400px;
        }

        .search-bar input {
            border: none;
            background: none;
            outline: none;
            width: 100%;
            margin-left: 10px;
            font-size: 1rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .notification {
            position: relative;
            cursor: pointer;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 1.3rem;
            color: var(--dark);
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-1 { background: linear-gradient(135deg, var(--primary), var(--secondary)); }
        .stat-2 { background: linear-gradient(135deg, var(--accent), #00b894); }
        .stat-3 { background: linear-gradient(135deg, var(--warning), #e17055); }
        .stat-4 { background: linear-gradient(135deg, #a29bfe, #6c5ce7); }

        .stat-info h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 160px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--success);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-content {
            padding: 20px;
        }

        .product-content h4 {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .product-content p {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .btn {
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #f1f2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }

        .modal-body {
            padding: 25px;
        }

        /* Cart Styles */
        .cart-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f2f6;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            overflow: hidden;
            flex-shrink: 0;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-details h4 {
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .cart-item-details p {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
        }

        .quantity-btn:hover {
            background: var(--primary);
            color: white;
        }

        .cart-total {
            padding: 20px 0;
            border-top: 1px solid #f1f2f6;
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* QRIS Payment */
        .qris-container {
            text-align: center;
            padding: 20px;
        }

        .qris-code {
            width: 200px;
            height: 200px;
            background: #f8f9fa;
            border-radius: 10px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            color: #7f8c8d;
        }

        .payment-instructions {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: left;
        }

        .payment-instructions ol {
            padding-left: 20px;
        }

        .payment-instructions li {
            margin-bottom: 8px;
        }

        /* Receipt Styles */
        .receipt {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 300px;
            margin: 0 auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #ddd;
        }

        .receipt-header h2 {
            color: var(--primary);
            margin-bottom: 5px;
        }

        .receipt-items {
            margin-bottom: 15px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .receipt-total {
            border-top: 2px dashed #ddd;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #ddd;
            font-size: 0.8rem;
            color: #7f8c8d;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .receipt-print, .receipt-print * {
                visibility: visible;
            }
            .receipt-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                box-shadow: none;
                border: none;
            }
            .no-print {
                display: none !important;
            }
            .receipt {
                box-shadow: none;
                border: 1px solid #000;
                max-width: none;
                width: 100%;
            }
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
            }
            .sidebar-header h2, .menu-item span, .menu-badge {
                display: none;
            }
            .main-content {
                margin-left: 80px;
            }
            .menu-item {
                justify-content: center;
                padding: 15px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block;
            }
            .search-bar {
                width: 200px;
            }
        }

        /* Tab Styles */
        .tab-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .tab-header {
            display: flex;
            border-bottom: 1px solid #f1f2f6;
            background: #f8f9fa;
        }
        
        .tab-btn {
            padding: 15px 25px;
            background: none;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #7f8c8d;
            position: relative;
        }
        
        .tab-btn.active {
            color: var(--primary);
        }
        
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
        }
        
        .tab-content {
            display: none;
            padding: 25px;
        }
        
        .tab-content.active {
            display: block;
        }
        
        /* Profile Styles */
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 600;
        }
        
        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .profile-info p {
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .member-badge {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .profile-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .profile-stat {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        
        .profile-stat h3 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            color: var(--primary);
        }
        
        .profile-stat p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        /* Promo Styles */
        .promo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .promo-header {
            padding: 20px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .promo-code {
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 1px;
        }
        
        .promo-discount {
            background: white;
            color: var(--primary);
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .promo-body {
            padding: 20px;
        }
        
        .promo-body p {
            margin-bottom: 15px;
            color: #7f8c8d;
        }
        
        .promo-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f1f2f6;
        }
        
        .promo-expiry {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* History Styles */
        .history-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .history-id {
            font-weight: 600;
            color: var(--dark);
        }
        
        .history-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .history-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-completed {
            background: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }
        
        .status-pending {
            background: rgba(243, 156, 18, 0.2);
            color: var(--warning);
        }
        
        .history-items {
            margin-bottom: 15px;
        }
        
        .history-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .history-total {
            display: flex;
            justify-content: space-between;
            font-weight: 600;
            padding-top: 15px;
            border-top: 1px solid #f1f2f6;
        }
        
        /* Settings Styles */
        .settings-group {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .settings-group h3 {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f2f6;
        }
        
        .setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f2f6;
        }
        
        .setting-item:last-child {
            border-bottom: none;
        }
        
        .setting-info h4 {
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .setting-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* Toggle Switch */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: var(--primary);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #7f8c8d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        .empty-state h3 {
            margin-bottom: 10px;
            font-weight: 500;
        }
        
        /* Favorites Styles */
        .favorite-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }
        
        .favorite-item:hover {
            transform: translateY(-3px);
        }
        
        .favorite-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .favorite-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .favorite-details {
            flex: 1;
        }
        
        .favorite-details h4 {
            margin-bottom: 5px;
        }
        
        .favorite-details p {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .favorite-price {
            font-weight: 600;
            color: var(--primary);
        }
        
        .favorite-actions {
            display: flex;
            gap: 10px;
        }
        
        .favorite-actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            color: #7f8c8d;
            transition: color 0.3s ease;
        }
        
        .favorite-actions button:hover {
            color: var(--primary);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .tab-header {
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .tab-btn {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-glass-cheers"></i>
            <h2>JuiceFresh</h2>
        </div>
        <div class="sidebar-menu">
            <div class="menu-item active" data-tab="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </div>
            <div class="menu-item" data-tab="favorites">
                <i class="fas fa-heart"></i>
                <span>Favorit</span>
                <span class="menu-badge" id="favorites-count">0</span>
            </div>
            <div class="menu-item" data-tab="promo">
                <i class="fas fa-gift"></i>
                <span>Promo</span>
                <span class="menu-badge" id="promo-count">3</span>
            </div>
            <div class="menu-item" data-tab="history">
                <i class="fas fa-history"></i>
                <span>Riwayat</span>
            </div>
            <div class="menu-item" data-tab="profile">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </div>
            <div class="menu-item" data-tab="settings">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </div>
            <div class="menu-item" id="cart-menu">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang</span>
                <span class="menu-badge" id="cart-count-badge">0</span>
            </div>
            <div class="menu-item" id="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari jus favoritmu...">
            </div>
            <div class="user-profile">
                <div class="notification">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">0</span>
                </div>
                <div class="cart-icon" id="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge" id="cart-badge">0</span>
                </div>
                <div class="user-avatar">
                    <?php if(session('user') && session('user')['name']): ?>
                        <?php echo e(substr(session('user')['name'], 0, 2)); ?>

                    <?php else: ?>
                        US
                    <?php endif; ?>
                </div>
                <div>
                    <div style="font-weight: 600;">
                        <?php if(session('user') && session('user')['name']): ?>
                            <?php echo e(session('user')['name']); ?>

                        <?php else: ?>
                            User
                        <?php endif; ?>
                    </div>
                    <div style="font-size: 0.8rem; color: #7f8c8d;">Member Gold</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Tab (Default) -->
        <div id="dashboard" class="tab-content active">
            <!-- Stats Cards -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-1">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="active-orders">0</h3>
                        <p>Pesanan Aktif</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-2">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="favorites-count-card">0</h3>
                        <p>Jus Favorit</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-3">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>156</h3>
                        <p>Poin Reward</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-4">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>Voucher Aktif</p>
                    </div>
                </div>
            </div>

            <!-- Recommended Products -->
            <div class="section-header">
                <h3>Menu Jus Terpopuler</h3>
                <a href="#" class="view-all">Lihat Semua</a>
            </div>
            <div class="products-grid" id="products-grid">
                <!-- Products will be loaded by JavaScript -->
            </div>
        </div>

        <!-- Favorites Tab -->
        <div id="favorites" class="tab-content">
            <div class="section-header">
                <h3>Jus Favorit Saya</h3>
            </div>
            
            <div id="favorites-list">
                <!-- Favorites will be loaded here -->
            </div>
            
            <div id="favorites-empty" class="empty-state">
                <i class="fas fa-heart"></i>
                <h3>Belum ada jus favorit</h3>
                <p>Tambahkan jus ke favorit untuk melihatnya di sini</p>
            </div>
        </div>

        <!-- Promo Tab -->
        <div id="promo" class="tab-content">
            <div class="section-header">
                <h3>Promo & Voucher</h3>
            </div>
            
            <div id="promo-list">
                <!-- Promo cards will be loaded here -->
            </div>
        </div>

        <!-- History Tab -->
        <div id="history" class="tab-content">
            <div class="section-header">
                <h3>Riwayat Pesanan</h3>
            </div>
            
            <div id="history-list">
                <!-- History cards will be loaded here -->
            </div>
            
            <div id="history-empty" class="empty-state">
                <i class="fas fa-history"></i>
                <h3>Belum ada riwayat pesanan</h3>
                <p>Pesanan Anda akan muncul di sini</p>
            </div>
        </div>

        <!-- Profile Tab -->
        <div id="profile" class="tab-content">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if(session('user') && session('user')['name']): ?>
                        <?php echo e(substr(session('user')['name'], 0, 2)); ?>

                    <?php else: ?>
                        US
                    <?php endif; ?>
                </div>
                <div class="profile-info">
                    <h2>
                        <?php if(session('user') && session('user')['name']): ?>
                            <?php echo e(session('user')['name']); ?>

                        <?php else: ?>
                            User
                        <?php endif; ?>
                    </h2>
                    <p>juicefresh@email.com</p>
                    <span class="member-badge">Member Gold</span>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="profile-stat">
                    <h3 id="total-orders">0</h3>
                    <p>Total Pesanan</p>
                </div>
                <div class="profile-stat">
                    <h3>156</h3>
                    <p>Poin Reward</p>
                </div>
                <div class="profile-stat">
                    <h3>12</h3>
                    <p>Jus Dicoba</p>
                </div>
                <div class="profile-stat">
                    <h3>3</h3>
                    <p>Voucher Aktif</p>
                </div>
            </div>
            
            <div class="settings-group">
                <h3>Informasi Pribadi</h3>
                <div class="form-group">
                    <label for="profile-name">Nama Lengkap</label>
                    <input type="text" id="profile-name" class="form-control" value="<?php if(session('user') && session('user')['name']): ?><?php echo e(session('user')['name']); ?><?php else: ?> User <?php endif; ?>">
                </div>
                <div class="form-group">
                    <label for="profile-email">Email</label>
                    <input type="email" id="profile-email" class="form-control" value="juicefresh@email.com">
                </div>
                <div class="form-group">
                    <label for="profile-phone">Nomor Telepon</label>
                    <input type="tel" id="profile-phone" class="form-control" value="+62 812 3456 7890">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="profile-birthdate">Tanggal Lahir</label>
                        <input type="date" id="profile-birthdate" class="form-control" value="1990-01-01">
                    </div>
                    <div class="form-group">
                        <label for="profile-gender">Jenis Kelamin</label>
                        <select id="profile-gender" class="form-control">
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary" id="save-profile">Simpan Perubahan</button>
            </div>
        </div>

        <!-- Settings Tab -->
        <div id="settings" class="tab-content">
            <div class="settings-group">
                <h3>Notifikasi</h3>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Notifikasi Pesanan</h4>
                        <p>Terima notifikasi untuk status pesanan</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Notifikasi Promo</h4>
                        <p>Terima notifikasi tentang promo dan penawaran khusus</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Notifikasi Newsletter</h4>
                        <p>Terima tips kesehatan dan resep jus terbaru</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>
            
            <div class="settings-group">
                <h3>Privasi & Keamanan</h3>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Verifikasi Dua Langkah</h4>
                        <p>Tambah keamanan ekstra untuk akun Anda</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Riwayat Pencarian</h4>
                        <p>Simpan riwayat pencarian Anda</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <button class="btn btn-outline" style="width: 100%; margin-top: 10px;">Ubah Kata Sandi</button>
            </div>
            
            <div class="settings-group">
                <h3>Tentang Aplikasi</h3>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Versi Aplikasi</h4>
                        <p>JuiceFresh v2.1.0</p>
                    </div>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Kebijakan Privasi</h4>
                        <p>Baca kebijakan privasi kami</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color: #7f8c8d;"></i>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Syarat & Ketentuan</h4>
                        <p>Baca syarat dan ketentuan penggunaan</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color: #7f8c8d;"></i>
                </div>
                <div class="setting-item">
                    <div class="setting-info">
                        <h4>Bantuan & Dukungan</h4>
                        <p>Dapatkan bantuan untuk masalah teknis</p>
                    </div>
                    <i class="fas fa-chevron-right" style="color: #7f8c8d;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div class="modal" id="cart-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Keranjang Belanja</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="cart-items">
                    <!-- Cart items will be loaded here -->
                </div>
                <div class="cart-total">
                    <span>Total:</span>
                    <span id="cart-total-price">Rp 0</span>
                </div>
                <button class="btn btn-primary" id="checkout-btn" style="width: 100%; margin-top: 20px;">Checkout</button>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal" id="payment-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Pembayaran QRIS</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="qris-container">
                    <div class="qris-code">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h3>Scan QR Code untuk Pembayaran</h3>
                    <div class="payment-instructions">
                        <h4>Instruksi Pembayaran:</h4>
                        <ol>
                            <li>Buka aplikasi e-wallet atau mobile banking Anda</li>
                            <li>Pilih fitur pembayaran QRIS</li>
                            <li>Scan QR code di atas</li>
                            <li>Konfirmasi pembayaran</li>
                            <li>Tunggu konfirmasi otomatis</li>
                        </ol>
                    </div>
                    <div class="cart-total">
                        <span>Total Pembayaran:</span>
                        <span id="payment-total">Rp 0</span>
                    </div>
                    <button class="btn btn-primary" id="confirm-payment" style="width: 100%; margin-top: 20px;">Konfirmasi Pembayaran</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal -->
    <div class="modal" id="receipt-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Struk Pembelian</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="receipt-content">
                    <!-- Receipt will be generated here -->
                </div>
                <button class="btn btn-primary" id="print-receipt" style="width: 100%; margin-top: 20px;">Cetak Struk</button>
                <button class="btn btn-outline" id="close-receipt" style="width: 100%; margin-top: 10px;">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Hidden div for printing -->
    <div id="print-area" style="display: none;"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Data produk dengan gambar yang sesuai
        const products = [
            { 
                id: 1, 
                name: "Apple Blast", 
                description: "Perpaduan apel hijau dan merah dengan sentuhan mint yang menyegarkan.", 
                price: 11000, 
                icon: "fa-apple-alt", 
                badge: "Terlaris",
                image: "https://images.unsplash.com/photo-1613478223719-2ab802602423?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80"
            },
            { 
                id: 2, 
                name: "Tropical Mix", 
                description: "Kombinasi jeruk, nanas, dan mangga yang memberikan rasa tropis yang eksotis.", 
                price: 16000, 
                icon: "fa-lemon", 
                badge: "Baru",
                image: "https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80"
            },
            { 
                id: 3, 
                name: "Green Detox", 
                description: "Campuran bayam, mentimun, apel hijau, dan lemon untuk detox alami.", 
                price: 13000, 
                icon: "fa-seedling", 
                badge: "Sehat",
                image: "https://images.unsplash.com/photo-1573246123716-6b1782bfc499?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80"
            },
            { 
                id: 4, 
                name: "Berry Delight", 
                description: "Perpaduan stroberi, blueberry, dan raspberry dengan yogurt rendah lemak.", 
                price: 15000, 
                icon: "fa-watermelon", 
                badge: "Manis",
                image: "https://www.juiceresipes.com/wp-content/uploads/2025/01/Berry-Delight-Smoothie.webp"
            },
            { 
                id: 5, 
                name: "Orange Zest", 
                description: "Jus jeruk segar dengan tambahan lemon untuk rasa yang lebih segar.", 
                price: 17000, 
                icon: "fa-orange", 
                badge: "Vit C",
                image: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRz07Z77wXq9xAXyOgBXyr87_Vc6tS6PXw3hg&s"
            },
            { 
                id: 6, 
                name: "Carrot Boost", 
                description: "Jus wortel dengan campuran apel dan jahe untuk energi ekstra.", 
                price: 8500, 
                icon: "fa-carrot", 
                badge: "Energi",
                image: "https://akcdn.detik.net.id/visual/2023/07/28/1493448938_43.jpeg?w=720&q=90"
            }
        ];

        // Data promo
        const promos = [
            {
                id: 1,
                code: "FRESH20",
                discount: "20%",
                title: "Diskon 20% untuk Pembelian Pertama",
                description: "Dapatkan diskon 20% untuk pembelian pertama Anda di JuiceFresh. Minimal pembelian Rp 30.000.",
                expiry: "31 Desember 2023"
            },
            {
                id: 2,
                code: "HEALTHY15",
                discount: "15%",
                title: "Diskon 15% Jus Sehat",
                description: "Khusus untuk jus kategori sehat seperti Green Detox dan Carrot Boost. Berlaku untuk semua pengguna.",
                expiry: "15 November 2023"
            },
            {
                id: 3,
                code: "WEEKEND10",
                discount: "10%",
                title: "Diskon Akhir Pekan",
                description: "Nikmati diskon 10% setiap akhir pekan untuk semua menu jus. Berlaku setiap Sabtu dan Minggu.",
                expiry: "31 Desember 2023"
            }
        ];

        // State aplikasi
        let cart = [];
        let orderHistory = [];
        let favorites = [];
        let activeTab = 'dashboard';

        // DOM Elements
        const productsGrid = document.getElementById('products-grid');
        const cartModal = document.getElementById('cart-modal');
        const paymentModal = document.getElementById('payment-modal');
        const receiptModal = document.getElementById('receipt-modal');
        const cartItems = document.getElementById('cart-items');
        const cartTotalPrice = document.getElementById('cart-total-price');
        const paymentTotal = document.getElementById('payment-total');
        const cartBadge = document.getElementById('cart-badge');
        const cartCountBadge = document.getElementById('cart-count-badge');
        const activeOrders = document.getElementById('active-orders');
        const cartIcon = document.getElementById('cart-icon');
        const cartMenu = document.getElementById('cart-menu');
        const checkoutBtn = document.getElementById('checkout-btn');
        const confirmPayment = document.getElementById('confirm-payment');
        const printReceipt = document.getElementById('print-receipt');
        const closeReceipt = document.getElementById('close-receipt');
        const printArea = document.getElementById('print-area');
        const logoutBtn = document.getElementById('logout-btn');
        const favoritesList = document.getElementById('favorites-list');
        const favoritesEmpty = document.getElementById('favorites-empty');
        const promoList = document.getElementById('promo-list');
        const historyList = document.getElementById('history-list');
        const historyEmpty = document.getElementById('history-empty');
        const favoritesCount = document.getElementById('favorites-count');
        const favoritesCountCard = document.getElementById('favorites-count-card');
        const promoCount = document.getElementById('promo-count');
        const totalOrders = document.getElementById('total-orders');
        const saveProfileBtn = document.getElementById('save-profile');

        // Initialize the app
        function init() {
            renderProducts();
            updateCartBadge();
            setupEventListeners();
            loadFavorites();
            loadPromos();
            loadHistory();
            updateProfileStats();
            
            // Check for session messages
            checkSessionMessages();
        }

        // Check for session messages from Laravel
        function checkSessionMessages() {
            // This would typically be handled by Laravel's session flashing
            // For now, we'll simulate it
            const urlParams = new URLSearchParams(window.location.search);
            const success = urlParams.get('success');
            const error = urlParams.get('error');
            
            if (success) {
                Swal.fire({
                    title: 'Sukses!',
                    text: decodeURIComponent(success),
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
            }
            
            if (error) {
                Swal.fire({
                    title: 'Error!',
                    text: decodeURIComponent(error),
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
            }
        }

        // Render products to the grid
        function renderProducts() {
            productsGrid.innerHTML = '';
            products.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                
                const isFavorite = favorites.some(fav => fav.id === product.id);
                
                productCard.innerHTML = `
                    <div class="product-image">
                        <img src="${product.image}" alt="${product.name}" loading="lazy">
                        ${product.badge ? `<div class="product-badge">${product.badge}</div>` : ''}
                        <button class="favorite-btn" data-id="${product.id}" style="position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.8); border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: ${isFavorite ? '#FF6B6B' : '#7f8c8d'};">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="product-content">
                        <h4>${product.name}</h4>
                        <p>${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">Rp ${product.price.toLocaleString('id-ID')}</div>
                            <button class="btn btn-primary" data-id="${product.id}">Tambah</button>
                        </div>
                    </div>
                `;
                productsGrid.appendChild(productCard);
            });
        }

        // Setup event listeners
        function setupEventListeners() {
            // Product add to cart buttons
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-primary') && e.target.textContent === 'Tambah') {
                    const productId = parseInt(e.target.getAttribute('data-id'));
                    addToCart(productId);
                }
                
                // Favorite buttons
                if (e.target.closest('.favorite-btn')) {
                    const btn = e.target.closest('.favorite-btn');
                    const productId = parseInt(btn.getAttribute('data-id'));
                    toggleFavorite(productId);
                }
            });

            // Cart icon and menu
            cartIcon.addEventListener('click', openCart);
            cartMenu.addEventListener('click', openCart);

            // Modal close buttons
            document.querySelectorAll('.close-modal').forEach(btn => {
                btn.addEventListener('click', function() {
                    this.closest('.modal').style.display = 'none';
                });
            });

            // Checkout button
            checkoutBtn.addEventListener('click', openPayment);

            // Confirm payment button
            confirmPayment.addEventListener('click', processPayment);

            // Print receipt button
            printReceipt.addEventListener('click', printReceiptFunc);

            // Close receipt button
            closeReceipt.addEventListener('click', function() {
                receiptModal.style.display = 'none';
            });

            // Menu toggle for mobile
            document.querySelector('.menu-toggle').addEventListener('click', function() {
                document.querySelector('.sidebar').classList.toggle('active');
            });

            // Close modals when clicking outside
            window.addEventListener('click', function(e) {
                if (e.target.classList.contains('modal')) {
                    e.target.style.display = 'none';
                }
            });

            // Logout button
            logoutBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: 'Apakah Anda yakin ingin keluar dari aplikasi?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#FF6B6B',
                    cancelButtonColor: '#7f8c8d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create a form to submit logout request
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '<?php echo e(route("logout")); ?>';
                        
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '<?php echo e(csrf_token()); ?>';
                        form.appendChild(csrfToken);
                        
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });

            // Search functionality
            const searchInput = document.querySelector('.search-bar input');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                filterProducts(searchTerm);
            });

            // Tab navigation
            document.querySelectorAll('.menu-item[data-tab]').forEach(item => {
                item.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });

            // Save profile button
            saveProfileBtn.addEventListener('click', saveProfile);
        }

        // Switch between tabs
        function switchTab(tabId) {
            // Update active tab in sidebar
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });
            document.querySelector(`.menu-item[data-tab="${tabId}"]`).classList.add('active');
            
            // Update active tab content
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabId).classList.add('active');
            
            activeTab = tabId;
        }

        // Filter products based on search term
        function filterProducts(searchTerm) {
            const filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm) ||
                product.description.toLowerCase().includes(searchTerm)
            );
            
            productsGrid.innerHTML = '';
            filteredProducts.forEach(product => {
                const productCard = document.createElement('div');
                productCard.className = 'product-card';
                
                const isFavorite = favorites.some(fav => fav.id === product.id);
                
                productCard.innerHTML = `
                    <div class="product-image">
                        <img src="${product.image}" alt="${product.name}" loading="lazy">
                        ${product.badge ? `<div class="product-badge">${product.badge}</div>` : ''}
                        <button class="favorite-btn" data-id="${product.id}" style="position: absolute; top: 10px; left: 10px; background: rgba(255,255,255,0.8); border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; display: flex; align-items: center; justify-content: center; color: ${isFavorite ? '#FF6B6B' : '#7f8c8d'};">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="product-content">
                        <h4>${product.name}</h4>
                        <p>${product.description}</p>
                        <div class="product-footer">
                            <div class="product-price">Rp ${product.price.toLocaleString('id-ID')}</div>
                            <button class="btn btn-primary" data-id="${product.id}">Tambah</button>
                        </div>
                    </div>
                `;
                productsGrid.appendChild(productCard);
            });
        }

        // Add product to cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);

            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    icon: product.icon,
                    image: product.image,
                    quantity: 1
                });
            }

            updateCartDisplay();
            updateCartBadge();

            Swal.fire({
                title: 'Berhasil!',
                text: `${product.name} telah ditambahkan ke keranjang`,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF6B6B'
            });
        }

        // Update cart display in modal
        function updateCartDisplay() {
            cartItems.innerHTML = '';
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<p style="text-align: center; color: #7f8c8d;">Keranjang kosong</p>';
                checkoutBtn.disabled = true;
            } else {
                checkoutBtn.disabled = false;
                
                cart.forEach(item => {
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    
                    cartItem.innerHTML = `
                        <div class="cart-item-image">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                        <div class="cart-item-details">
                            <h4>${item.name}</h4>
                            <p>Rp ${item.price.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="cart-item-controls">
                            <button class="quantity-btn" data-id="${item.id}" data-action="decrease">-</button>
                            <span>${item.quantity}</span>
                            <button class="quantity-btn" data-id="${item.id}" data-action="increase">+</button>
                        </div>
                    `;
                    cartItems.appendChild(cartItem);
                });

                // Add event listeners to quantity buttons
                document.querySelectorAll('.quantity-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const productId = parseInt(this.getAttribute('data-id'));
                        const action = this.getAttribute('data-action');
                        updateQuantity(productId, action);
                    });
                });
            }

            // Update total price
            const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            cartTotalPrice.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            paymentTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }

        // Update product quantity in cart
        function updateQuantity(productId, action) {
            const item = cart.find(item => item.id === productId);
            
            if (action === 'increase') {
                item.quantity += 1;
            } else if (action === 'decrease') {
                item.quantity -= 1;
                if (item.quantity === 0) {
                    cart = cart.filter(i => i.id !== productId);
                }
            }
            
            updateCartDisplay();
            updateCartBadge();
        }

        // Update cart badge
        function updateCartBadge() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartBadge.textContent = totalItems;
            cartCountBadge.textContent = totalItems;
        }

        // Open cart modal
        function openCart() {
            updateCartDisplay();
            cartModal.style.display = 'flex';
        }

        // Open payment modal
        function openPayment() {
            if (cart.length === 0) {
                Swal.fire({
                    title: 'Keranjang Kosong',
                    text: 'Tambahkan produk ke keranjang terlebih dahulu',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
                return;
            }
            
            cartModal.style.display = 'none';
            paymentModal.style.display = 'flex';
        }

        // Process payment
        function processPayment() {
            // Simulate payment processing
            Swal.fire({
                title: 'Memproses Pembayaran...',
                text: 'Harap tunggu sebentar',
                icon: 'info',
                showConfirmButton: false,
                allowOutsideClick: false
            });

            setTimeout(() => {
                Swal.close();
                
                // Create order
                const orderId = 'JF' + Date.now().toString().slice(-6);
                const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                
                const order = {
                    id: orderId,
                    items: [...cart],
                    total: total,
                    date: new Date().toLocaleString('id-ID'),
                    status: 'completed'
                };
                
                orderHistory.push(order);
                activeOrders.textContent = orderHistory.length;
                updateProfileStats();
                
                // Show receipt
                showReceipt(order);
                
                // Clear cart
                cart = [];
                updateCartBadge();
                
                paymentModal.style.display = 'none';
            }, 3000);
        }

        // Show receipt
        function showReceipt(order) {
            const receiptContent = document.getElementById('receipt-content');
            
            let itemsHTML = '';
            order.items.forEach(item => {
                itemsHTML += `
                    <div class="receipt-item">
                        <span>${item.name} x${item.quantity}</span>
                        <span>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</span>
                    </div>
                `;
            });
            
            receiptContent.innerHTML = `
                <div class="receipt receipt-print">
                    <div class="receipt-header">
                        <h2>JuiceFresh</h2>
                        <p>Struk Pembelian</p>
                        <p>${order.date}</p>
                        <p>Order ID: ${order.id}</p>
                    </div>
                    <div class="receipt-items">
                        ${itemsHTML}
                    </div>
                    <div class="receipt-total">
                        <span>Total:</span>
                        <span>Rp ${order.total.toLocaleString('id-ID')}</span>
                    </div>
                    <div class="receipt-footer">
                        <p>Terima kasih atas kunjungan Anda</p>
                        <p>www.juicefresh.com</p>
                    </div>
                </div>
            `;
            
            receiptModal.style.display = 'flex';
        }

        // Print receipt function
        function printReceiptFunc() {
            // Copy receipt content to print area
            const receiptContent = document.querySelector('.receipt-print').cloneNode(true);
            printArea.innerHTML = '';
            printArea.appendChild(receiptContent);
            
            // Show print dialog
            window.print();
            
            // Show success message
            Swal.fire({
                title: 'Struk Berhasil Dicetak',
                text: 'Struk pembelian telah dikirim ke printer',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF6B6B'
            });
        }

        // Toggle favorite status
        function toggleFavorite(productId) {
            const product = products.find(p => p.id === productId);
            const existingIndex = favorites.findIndex(fav => fav.id === productId);
            
            if (existingIndex !== -1) {
                // Remove from favorites
                favorites.splice(existingIndex, 1);
                Swal.fire({
                    title: 'Dihapus dari Favorit',
                    text: `${product.name} telah dihapus dari daftar favorit`,
                    icon: 'info',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
            } else {
                // Add to favorites
                favorites.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    description: product.description
                });
                Swal.fire({
                    title: 'Ditambahkan ke Favorit',
                    text: `${product.name} telah ditambahkan ke daftar favorit`,
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
            }
            
            // Update UI
            updateFavoritesDisplay();
            renderProducts(); // Re-render products to update heart icons
        }

        // Load favorites
        function loadFavorites() {
            // In a real app, this would come from an API or localStorage
            // For demo, we'll start with an empty array
            favorites = [];
            updateFavoritesDisplay();
        }

        // Update favorites display
        function updateFavoritesDisplay() {
            favoritesCount.textContent = favorites.length;
            favoritesCountCard.textContent = favorites.length;
            
            if (favorites.length === 0) {
                favoritesList.style.display = 'none';
                favoritesEmpty.style.display = 'block';
            } else {
                favoritesList.style.display = 'block';
                favoritesEmpty.style.display = 'none';
                
                favoritesList.innerHTML = '';
                favorites.forEach(item => {
                    const favoriteItem = document.createElement('div');
                    favoriteItem.className = 'favorite-item';
                    
                    favoriteItem.innerHTML = `
                        <div class="favorite-image">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                        <div class="favorite-details">
                            <h4>${item.name}</h4>
                            <p>${item.description}</p>
                            <div class="favorite-price">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <div class="favorite-actions">
                            <button class="add-to-cart" data-id="${item.id}" title="Tambah ke Keranjang">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            <button class="remove-favorite" data-id="${item.id}" title="Hapus dari Favorit">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    
                    favoritesList.appendChild(favoriteItem);
                });
                
                // Add event listeners to favorite actions
                document.querySelectorAll('.add-to-cart').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const productId = parseInt(this.getAttribute('data-id'));
                        addToCart(productId);
                    });
                });
                
                document.querySelectorAll('.remove-favorite').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const productId = parseInt(this.getAttribute('data-id'));
                        toggleFavorite(productId);
                    });
                });
            }
        }

        // Load promos
        function loadPromos() {
            promoList.innerHTML = '';
            promos.forEach(promo => {
                const promoCard = document.createElement('div');
                promoCard.className = 'promo-card';
                
                promoCard.innerHTML = `
                    <div class="promo-header">
                        <div class="promo-code">${promo.code}</div>
                        <div class="promo-discount">${promo.discount}</div>
                    </div>
                    <div class="promo-body">
                        <h4>${promo.title}</h4>
                        <p>${promo.description}</p>
                        <div class="promo-footer">
                            <div class="promo-expiry">Berlaku hingga: ${promo.expiry}</div>
                            <button class="btn btn-outline" data-code="${promo.code}">Gunakan</button>
                        </div>
                    </div>
                `;
                
                promoList.appendChild(promoCard);
            });
            
            // Add event listeners to promo buttons
            document.querySelectorAll('.promo-card .btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const code = this.getAttribute('data-code');
                    Swal.fire({
                        title: 'Kode Diskon Disalin!',
                        text: `Kode ${code} telah disalin ke clipboard`,
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#FF6B6B'
                    });
                });
            });
        }

        // Load order history
        function loadHistory() {
            // In a real app, this would come from an API
            // For demo, we'll use the orderHistory array
            updateHistoryDisplay();
        }

        // Update history display
        function updateHistoryDisplay() {
            if (orderHistory.length === 0) {
                historyList.style.display = 'none';
                historyEmpty.style.display = 'block';
            } else {
                historyList.style.display = 'block';
                historyEmpty.style.display = 'none';
                
                historyList.innerHTML = '';
                orderHistory.forEach(order => {
                    const historyCard = document.createElement('div');
                    historyCard.className = 'history-card';
                    
                    let itemsHTML = '';
                    order.items.forEach(item => {
                        itemsHTML += `
                            <div class="history-item">
                                <span>${item.name} x${item.quantity}</span>
                                <span>Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</span>
                            </div>
                        `;
                    });
                    
                    historyCard.innerHTML = `
                        <div class="history-header">
                            <div>
                                <div class="history-id">Order #${order.id}</div>
                                <div class="history-date">${order.date}</div>
                            </div>
                            <div class="history-status status-completed">Selesai</div>
                        </div>
                        <div class="history-items">
                            ${itemsHTML}
                        </div>
                        <div class="history-total">
                            <span>Total:</span>
                            <span>Rp ${order.total.toLocaleString('id-ID')}</span>
                        </div>
                    `;
                    
                    historyList.appendChild(historyCard);
                });
            }
        }

        // Update profile statistics
        function updateProfileStats() {
            totalOrders.textContent = orderHistory.length;
        }

        // Save profile changes
        function saveProfile() {
            Swal.fire({
                title: 'Profil Diperbarui!',
                text: 'Perubahan pada profil Anda telah disimpan',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF6B6B'
            });
        }

        // Initialize the app
        init();
    </script>
</body>
</html><?php /**PATH C:\laragon\www\TokoJus\resources\views/dashboard.blade.php ENDPATH**/ ?>