<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Boy Dashboard | Alpha Computer Accessories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ================== THEME VARIABLES ================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
        }

        /* ================== HEADER ================== */
        .header {
            background: white;
            box-shadow: var(--shadow);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo h1 {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .logo span {
            color: var(--accent);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .user-info:hover {
            background-color: var(--light-gray);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* ================== STATUS TOGGLE ================== */
        .status-toggle-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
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
            transition: var(--transition);
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: var(--transition);
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: var(--success);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(30px);
        }

        .status-text {
            font-weight: 500;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .status-text.active {
            color: var(--success);
        }

        .status-text.inactive {
            color: var(--danger);
        }

        /* ================== BUTTONS ================== */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .btn i {
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background-color: #dde1e7;
            transform: translateY(-2px);
        }

        .btn-warning {
            background-color: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background-color: #e67e22;
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        /* ================== DASHBOARD STATS ================== */
        .dashboard {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            font-size: 2rem;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .page-title p {
            color: var(--gray);
            font-size: 0.95rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .stat-card.total-deliveries::before {
            background: var(--primary);
        }

        .stat-card.today-deliveries::before {
            background: var(--secondary);
        }

        .stat-card.pending-orders::before {
            background: var(--warning);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 20px;
        }

        .stat-card.total-deliveries .stat-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }

        .stat-card.today-deliveries .stat-icon {
            background: linear-gradient(135deg, var(--secondary), #5a08a0);
        }

        .stat-card.pending-orders .stat-icon {
            background: linear-gradient(135deg, var(--warning), #e67e22);
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .stat-change {
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.negative {
            color: var(--danger);
        }

        /* ================== ORDER LIST SECTION ================== */
        .order-list-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .order-list-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-section {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            background-color: white;
            color: var(--dark);
            font-size: 0.9rem;
            cursor: pointer;
        }

        /* ================== UPDATED: SCROLLABLE TABLE ================== */
        .table-container {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--light-gray);
            max-height: 500px;
            position: relative;
        }

        /* Scrollbar styling */
        .table-container::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: var(--light-gray);
            border-radius: 4px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: var(--gray);
            border-radius: 4px;
            transition: var(--transition);
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* Fixed header for table */
        .order-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .order-table thead {
            background-color: var(--light);
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .order-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--dark);
            border-bottom: 2px solid var(--light-gray);
            white-space: nowrap;
        }

        .order-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-gray);
            white-space: nowrap;
        }

        .order-table tbody {
            display: block;
            overflow-y: auto;
            max-height: 400px;
        }

        .order-table thead, .order-table tbody tr {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .order-table tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
        }

        .order-table tr:last-child td {
            border-bottom: 1px solid var(--light-gray);
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-pending {
            background-color: rgba(241, 196, 15, 0.2);
            color: var(--warning);
        }

        .status-picked {
            background-color: rgba(52, 152, 219, 0.2);
            color: #2980b9;
        }

        .status-delivered {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }

        /* Scroller indicator */
        .scroller-indicator {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
            padding: 8px;
            border-radius: 50%;
            display: none;
            animation: bounce 2s infinite;
            z-index: 5;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(-50%); }
            50% { transform: translateY(calc(-50% + 5px)); }
        }

        /* ================== FOOTER ================== */
        .footer {
            background: white;
            padding: 25px 30px;
            text-align: center;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.05);
            margin-top: 40px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-logo h2 {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .footer-logo span {
            color: var(--accent);
        }

        .footer-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        /* ================== PROFILE MODAL ================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: var(--border-radius);
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 25px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: var(--transition);
        }

        .modal-close:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 25px;
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            align-items: center;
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
            font-weight: 700;
            margin-bottom: 15px;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .profile-role {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .profile-details {
            background-color: var(--light);
            padding: 20px;
            border-radius: var(--border-radius);
        }

        .profile-details-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .detail-value {
            color: var(--dark);
            font-weight: 500;
        }

        .modal-footer {
            padding: 20px 25px;
            background-color: var(--light);
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            border-top: 1px solid var(--light-gray);
        }

        /* ================== EDIT PROFILE MODAL ================== */
        .edit-profile-modal {
            max-width: 600px;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: var(--transition);
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-control.error {
            border-color: var(--danger);
        }

        .form-control.success {
            border-color: var(--success);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-with-icon input {
            padding-left: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            background: none;
            border: none;
            font-size: 1rem;
        }

        .select-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 0.95rem;
            background-color: white;
            color: var(--dark);
            cursor: pointer;
            transition: var(--transition);
        }

        .select-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .error-message {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .success-message {
            color: var(--success);
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .message-box {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message-box.success {
            background-color: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: var(--success);
        }

        .message-box.error {
            background-color: rgba(231, 76, 60, 0.1);
            border: 1px solid rgba(231, 76, 60, 0.3);
            color: var(--danger);
        }

        .message-box.info {
            background-color: rgba(52, 152, 219, 0.1);
            border: 1px solid rgba(52, 152, 219, 0.3);
            color: #2980b9;
        }

        /* ================== ORDER DETAILS MODAL ================== */
        .order-details-modal {
            max-width: 600px;
        }

        .order-details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .order-status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .order-status-badge.pending {
            background-color: rgba(241, 196, 15, 0.2);
            color: var(--warning);
        }

        .order-status-badge.accepted {
            background-color: rgba(52, 152, 219, 0.2);
            color: #2980b9;
        }

        .order-status-badge.delivered {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 500;
            color: var(--dark);
        }

        .order-items {
            margin-bottom: 25px;
        }

        .order-items-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .items-list {
            background: var(--light);
            border-radius: 8px;
            padding: 15px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: 500;
        }

        .item-qty {
            color: var(--gray);
        }

        .item-price {
            font-weight: 600;
            color: var(--primary);
        }

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .total-label {
            font-size: 1.1rem;
        }

        .total-value {
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* OTP Section */
        .otp-section {
            background: var(--light);
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            display: none;
        }

        .otp-section.active {
            display: block;
        }

        .otp-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .otp-input-group {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 15px;
        }

        .otp-input {
            width: 60px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            outline: none;
            transition: var(--transition);
        }

        .otp-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .otp-input.valid {
            border-color: var(--success);
            background-color: rgba(46, 204, 113, 0.1);
        }

        .otp-input.invalid {
            border-color: var(--danger);
            background-color: rgba(231, 76, 60, 0.1);
        }

        .otp-timer {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .otp-timer span {
            color: var(--danger);
            font-weight: 600;
        }

        .otp-message {
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .otp-message.success {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }

        .otp-message.error {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--danger);
        }

        .otp-message.info {
            background-color: rgba(52, 152, 219, 0.2);
            color: #2980b9;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-full {
            flex: 1;
            min-width: 150px;
        }

        /* Loading State */
        .loading {
            color: var(--gray);
            text-align: center;
            padding: 20px;
            font-style: italic;
        }

        /* ================== RESPONSIVE DESIGN ================== */
        @media (max-width: 992px) {
            .dashboard {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .order-info-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .table-container {
                max-height: 450px;
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .header-right {
                width: 100%;
                justify-content: space-between;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .order-list-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-section {
                width: 100%;
                justify-content: space-between;
            }
            
            .table-container {
                font-size: 0.85rem;
                max-height: 400px;
            }
            
            .order-table th, .order-table td {
                padding: 10px;
            }
            
            .modal {
                max-width: 95%;
            }
            
            .scroller-indicator {
                display: none !important;
            }
            
            .otp-input-group {
                justify-content: center;
            }
            
            .otp-input {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            .dashboard {
                padding: 15px;
            }
            
            .stat-card, .order-list-section, .map-container {
                padding: 20px;
            }
            
            .table-container {
                max-height: 350px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <h1>Alpha <span>Delivery</span></h1>
            <p>Computer Accessories</p>
        </div>
        
        <div class="header-right">
            <div class="status-toggle-container">
                <div class="toggle-switch">
                    <input type="checkbox" id="onlineToggle" checked onclick="toggleStatus()">
                    <span class="toggle-slider"></span>
                </div>
                <span class="status-text active" id="statusText">Online</span>
            </div>
            
            <div class="user-info" onclick="openProfileModal()">
                <div class="user-avatar" id="userAvatar">RS</div>
                <div class="user-details">
                    <span class="user-name" id="userName">Loading...</span>
                    <span class="user-role">Delivery Boy</span>
                </div>
                <i class="fas fa-chevron-down"></i>
            </div>
            
            <button class="btn btn-danger" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </div>
    </header>
    
    <!-- Main Dashboard -->
    <main class="dashboard">
        <div class="page-title">
            <h1>Delivery Dashboard</h1>
            <p id="welcomeMessage">Welcome back! Track your deliveries and earnings here.</p>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card total-deliveries">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-value" id="totalDeliveries">0</div>
                <div class="stat-label">Total Deliveries</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span id="totalDeliveriesChange">Loading...</span>
                </div>
            </div>
            
            <div class="stat-card today-deliveries">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-value" id="todayDeliveries">0</div>
                <div class="stat-label">Today's Deliveries</div>
                <div class="stat-change positive" id="todayDeliveriesChange">
                    <i class="fas fa-arrow-up"></i>
                    <span>Loading...</span>
                </div>
            </div>
            
            <div class="stat-card pending-orders">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value" id="pendingOrders">0</div>
                <div class="stat-label">Pending Orders</div>
                <div class="stat-change negative" id="pendingOrdersChange">
                    <i class="fas fa-arrow-down"></i>
                    <span>Loading...</span>
                </div>
            </div>
        </div>

        
        <!-- Order List Section -->
        <div class="order-list-section">
            <div class="order-list-header">
                <h2 class="section-title">
                    <i class="fas fa-list"></i>
                    <span>Order List</span>
                </h2>
            </div>
            
            <div class="table-container" id="orderTableContainer">
                <!-- Scroller indicator (only shows on desktop) -->
                <div class="scroller-indicator" id="scrollerIndicator">
                    <i class="fas fa-arrow-down"></i>
                </div>
                
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Location</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->name }}</td>
                            <td>  @if(strlen($order->address) > 10)
                                {{ substr($order->address, 0, 10) }}...
                              @else
                                     {{ $order->address }}
                              @endif</td>
                            <td>₹{{ $order->total_amount }}</td>
                            <td>
                                 <button class="btn btn-primary btn-sm" onclick="openOrderDetails('{{ $order->id }}')">
                                         <i class="fas fa-eye"></i>
                                         <span>Details</span>
                                 </button>
                            </td>
                        </tr>
                      @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Order count and navigation -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                <div style="color: var(--gray); font-size: 0.9rem;">
                    Showing <span id="orderCount">{{ count($orders) }}</span> orders
                </div>
                <div style="display: flex; gap: 10px;">
                    <button class="btn btn-secondary btn-sm" onclick="scrollToTop()">
                        <i class="fas fa-arrow-up"></i>
                        <span>Top</span>
                    </button>
                    <button class="btn btn-secondary btn-sm" onclick="scrollToBottom()">
                        <i class="fas fa-arrow-down"></i>
                        <span>Bottom</span>
                    </button>
                </div>
            </div>
        </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <h2>Alpha <span>Delivery</span></h2>
            </div>
            
            <div class="footer-info">
                <p>&copy; 2026 Alpha Computer Accessories. All rights reserved.</p>
                <p>Delivery Boy Dashboard v2.0</p>
            </div>
            
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Help Center</a>
            </div>
        </div>
    </footer>
    
    <!-- Profile Modal -->
    <div class="modal-overlay" id="profileModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-user-circle"></i> Delivery Boy Profile</h3>
                <button class="modal-close" onclick="closeProfileModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="profile-info">
                    <div class="profile-avatar" id="profileAvatar">RS</div>
                    <h3 class="profile-name" id="profileName">Loading...</h3>
                    <p class="profile-role">Delivery Boy</p>
                </div>
                
                <div class="profile-details">
                    <h4 class="profile-details-title">
                        <i class="fas fa-info-circle"></i>
                        Personal Information
                    </h4>
                    
                    <div class="detail-row">
                        <span class="detail-label">Employee ID</span>
                        <span class="detail-value" id="profileEmployeeId">DB-0</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Phone Number</span>
                        <span class="detail-value" id="profilePhone">Loading...</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Email Address</span>
                        <span class="detail-value" id="profileEmail">Loading...</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Vehicle Type</span>
                        <span class="detail-value" id="profileVehicle">Loading...</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">License Number</span>
                        <span class="detail-value" id="profileLicense">Loading...</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Joining Date</span>
                        <span class="detail-value" id="profileJoiningDate">Loading...</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Last Login</span>
                        <span class="detail-value" id="profileLastLogin">Loading...</span>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="openEditProfileModal()">
                    <i class="fas fa-edit"></i>
                    <span>Edit Profile</span>
                </button>
                <button class="btn btn-primary" onclick="closeProfileModal()">
                    <i class="fas fa-times"></i>
                    <span>Close</span>
                </button>
            </div>
        </div>
    </div>
    

    
    <!-- Edit Profile Modal -->
    <div class="modal-overlay" id="editProfileModal">
        <div class="modal edit-profile-modal">
            <div class="modal-header">
                <h3><i class="fas fa-user-edit"></i> Edit Profile</h3>
                <button class="modal-close" onclick="closeEditProfileModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <!-- Message Box -->
                <div class="message-box" id="editProfileMessage" style="display: none;"></div>
                
                <form id="editProfileForm">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h4 class="form-section-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </h4>
                        
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" class="form-control" id="editName" placeholder="Enter your full name" required>
                            </div>
                            <div class="error-message" id="editNameError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="tel" class="form-control" id="editPhone" placeholder="Enter your phone number" required>
                            </div>
                            <div class="error-message" id="editPhoneError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" class="form-control" id="editEmail" placeholder="Enter your email address" required>
                            </div>
                            <div class="error-message" id="editEmailError"></div>
                        </div>
                    </div>
                    
                    <!-- Vehicle Information Section -->
                    <div class="form-section">
                        <h4 class="form-section-title">
                            <i class="fas fa-motorcycle"></i>
                            Vehicle Information
                        </h4>
                        
                        <div class="form-group">
                            <label class="form-label">Vehicle Type</label>
                            <select class="select-control" id="editVehicleType" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="cycle">Cycle</option>
                                <option value="bike">Bike</option>
                                <option value="car">Car</option>
                            </select>
                            <div class="error-message" id="editVehicleTypeError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">License Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-id-card"></i>
                                <input type="text" class="form-control" id="editLicense" placeholder="Enter your driving license number">
                            </div>
                            <div class="error-message" id="editLicenseError"></div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeEditProfileModal()">
                            <i class="fas fa-times"></i>
                            <span>Cancel</span>
                        </button>
                        <button type="button" class="btn btn-warning" onclick="openChangePasswordModal()">
                            <i class="fas fa-key"></i>
                            <span>Change Password</span>
                        </button>
                        <button type="submit" class="btn btn-primary" id="editProfileBtn">
                            <i class="fas fa-save"></i>
                            <span>Save Changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Change Password Modal -->
    <div class="modal-overlay" id="changePasswordModal">
        <div class="modal edit-profile-modal">
            <div class="modal-header">
                <h3><i class="fas fa-key"></i> Change Password</h3>
                <button class="modal-close" onclick="closeChangePasswordModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <!-- Message Box -->
                <div class="message-box" id="changePasswordMessage" style="display: none;"></div>
                
                <form id="changePasswordForm">
                    <div class="form-section">
                        <div class="form-group">
                            <label class="form-label">Old Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" id="changeOldPassword" placeholder="Enter your old password" required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('changeOldPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="error-message" id="changeOldPasswordError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-key"></i>
                                <input type="password" class="form-control" id="changeNewPassword" placeholder="Enter new password" required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('changeNewPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="error-message" id="changeNewPasswordError"></div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-key"></i>
                                <input type="password" class="form-control" id="changeConfirmPassword" placeholder="Confirm new password" required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('changeConfirmPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="error-message" id="changeConfirmPasswordError"></div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeChangePasswordModal()">
                                <i class="fas fa-times"></i>
                                <span>Cancel</span>
                            </button>
                            <button type="submit" class="btn btn-primary" id="changePasswordBtn">
                                <i class="fas fa-save"></i>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Order Details Modal -->
    <div class="modal-overlay" id="orderDetailsModal">
        <div class="modal order-details-modal">
            <div class="modal-header">
                <h3><i class="fas fa-box-open"></i> Order Details</h3>
                <button class="modal-close" onclick="closeOrderDetails()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <div class="order-details-header">
                    <h4 id="orderIdDisplay">Loading...</h4>
                    <span class="order-status-badge pending" id="orderStatusBadge">Loading...</span>
                </div>
                
                <div class="order-info-grid">
                    <div class="info-item">
                        <span class="info-label">Customer Name</span>
                        <span class="info-value" id="customerName">Loading...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone Number</span>
                        <span class="info-value" id="customerPhone">Loading...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Order Date</span>
                        <span class="info-value" id="orderDate">Loading...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Payment Method</span>
                        <span class="info-value" id="paymentMethod">Loading...</span>
                    </div>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Delivery Address</span>
                    <span class="info-value" id="deliveryAddress" style="white-space: pre-wrap; word-break: break-word;">Loading...</span>
                </div>
                
                <div class="order-items">
                    <h5 class="order-items-title">Order Items</h5>
                    <div class="items-list" id="itemsList">
                        <div class="loading">Loading items...</div>
                    </div>
                </div>
                
                <div class="order-total">
                    <div class="total-label">Total Amount</div>
                    <div class="total-value" id="orderTotal">₹0</div>
                </div>
                
                <!-- OTP Section (Initially Hidden) -->
                <div class="otp-section" id="otpSection">
                    <h5 class="otp-title">
                        <i class="fas fa-shield-alt"></i>
                        OTP Verification
                    </h5>
                    
                    <div class="otp-message info">
                        <i class="fas fa-info-circle"></i>
                        OTP has been sent to customer's email: <strong id="customerEmail">Loading...</strong>
                    </div>
                    
                    <div class="otp-input-group">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 1)">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 2)">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 3)">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 4)">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 5)">
                        <input type="text" class="otp-input" maxlength="1" onkeyup="moveToNext(this, 6)">
                    </div>
                    
                    <div class="otp-timer">
                        OTP valid for: <span id="otpTimer">02:00</span> minutes
                    </div>
                    
                    <div class="otp-message" id="otpMessage" style="display: none;"></div>
                    
                    <div class="action-buttons" style="margin-top: 20px;">
                        <button class="btn btn-secondary" onclick="resendOTP()">
                            <i class="fas fa-redo"></i>
                            <span>Resend OTP</span>
                        </button>
                        <button class="btn btn-success" onclick="verifyOTP()">
                            <i class="fas fa-check-circle"></i>
                            <span>Verify OTP</span>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <div class="action-buttons" id="orderActionButtons">
                    <button class="btn btn-danger btn-full" id="rejectBtn" onclick="rejectOrder()">
                        <i class="fas fa-times-circle"></i>
                        <span>Reject Order</span>
                    </button>
                    <button class="btn btn-success btn-full" id="acceptBtn" onclick="acceptOrder()">
                        <i class="fas fa-check-circle"></i>
                        <span>Accept Delivery</span>
                    </button>
                    <button class="btn btn-warning btn-full" id="outForDeliveryBtn" style="display: none;" onclick="outForDelivery()">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Out for Delivery</span>
                    </button>
                    <button class="btn btn-primary btn-full" id="sendOtpBtn" style="display: none;" onclick="sendOTP()">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send OTP to Customer</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentOrderId = '';
        let otpTimerInterval;
        let otpTimeLeft = 120; // 2 minutes in seconds
        let generatedOTP = '123456'; // Static OTP for demo
        let currentOrderData = null; // Store current order data
        let userProfileData = null; // Store user profile data
        
        // Function to get auth token from localStorage
        function getAuthToken() {
            return localStorage.getItem('deliveryAuthToken');
        }
        
        // Function to check if user is authenticated
        function isAuthenticated() {
            const token = getAuthToken();
            return !!token;
        }
        
        // Function to redirect to login if token is invalid
        function redirectToLogin() {
            localStorage.removeItem('deliveryAuthToken');
            localStorage.removeItem('deliveryUser');
            localStorage.removeItem('rememberedEmail');
            window.location.href = '/delivery-boy-login';
        }
        
        // Function to validate token with server
        async function validateToken() {
            const token = getAuthToken();
            
            if (!token) {
                redirectToLogin();
                return false;
            }
            
            try {
                const response = await fetch('http://127.0.0.1:8000/api/delivery-boy/profile', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.status === 401 || response.status === 403) {
                    // Token is invalid or expired
                    redirectToLogin();
                    return false;
                }
                
                return true;
            } catch (error) {
                console.error('Token validation error:', error);
                // If there's a network error, we'll still check token in actual API calls
                return true;
            }
        }
        
        // Function to fetch delivery boy profile from API
        async function fetchDeliveryBoyProfile() {
            const token = getAuthToken();
            
            if (!token) {
                console.error('No authentication token found');
                redirectToLogin();
                return null;
            }
            
            try {
                const response = await fetch('http://127.0.0.1:8000/api/delivery-boy/profile', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    if (response.status === 401 || response.status === 403) {
                        // Token expired or invalid
                        redirectToLogin();
                        return null;
                    }
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    return data.data;
                } else {
                    throw new Error('Failed to fetch profile data');
                }
            } catch (error) {
                console.error('Error fetching profile:', error);
                
                // If it's an auth error, redirect to login
                if (error.message.includes('401') || error.message.includes('403') || error.message.includes('Unauthenticated')) {
                    redirectToLogin();
                }
                
                return null;
            }
        }
        
        // Function to fetch dashboard stats from API
        async function fetchDashboardStats() {
            const token = getAuthToken();
            
            if (!token) {
                console.error('No authentication token found');
                return null;
            }
            
            try {
                const response = await fetch('http://127.0.0.1:8000/api/delivery-boy/dashboard-stats', {
                    method: 'GET',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    if (response.status === 401 || response.status === 403) {
                        // Token expired or invalid
                        redirectToLogin();
                        return null;
                    }
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    return data.data;
                } else {
                    throw new Error('Failed to fetch dashboard stats');
                }
            } catch (error) {
                console.error('Error fetching dashboard stats:', error);
                
                // If it's an auth error, redirect to login
                if (error.message.includes('401') || error.message.includes('403') || error.message.includes('Unauthenticated')) {
                    redirectToLogin();
                }
                
                return null;
            }
        }
        
        // Function to update dashboard stats cards
        function updateDashboardStats(stats) {
            if (!stats) return;
            
            // Update total deliveries
            document.getElementById('totalDeliveries').textContent = stats.total_deliveries || 0;
            document.getElementById('totalDeliveriesChange').textContent = 
                stats.total_deliveries_change || 'No change';
            
            // Update today's deliveries
            document.getElementById('todayDeliveries').textContent = stats.today_deliveries || 0;
            document.getElementById('todayDeliveriesChange').innerHTML = 
                `<i class="fas fa-arrow-up"></i><span>${stats.today_deliveries_change || 'No change'}</span>`;
            
            // Update pending orders
            document.getElementById('pendingOrders').textContent = stats.pending_orders || 0;
            document.getElementById('pendingOrdersChange').innerHTML = 
                `<i class="fas fa-arrow-down"></i><span>${stats.pending_orders_change || 'No change'}</span>`;
        }
        
        // Function to update header with profile data
        function updateHeaderWithProfile(profile) {
            if (!profile) return;
            
            // Update user avatar with initials
            const initials = getInitials(profile.name);
            document.getElementById('userAvatar').textContent = initials;
            
            // Update user name
            document.getElementById('userName').textContent = profile.name;
            
            // Update welcome message
            document.getElementById('welcomeMessage').textContent = 
                `Welcome back, ${profile.name}! Track your deliveries and earnings here.`;
        }
        
        // Function to update profile modal with data
        function updateProfileModalWithData(profile) {
            if (!profile) return;
            
            // Update avatar with initials
            const initials = getInitials(profile.name);
            document.getElementById('profileAvatar').textContent = initials;
            
            // Update profile name
            document.getElementById('profileName').textContent = profile.name;
            
            // Update profile details
            document.getElementById('profileEmployeeId').textContent = `DB-${profile.id}`;
            document.getElementById('profilePhone').textContent = profile.number || profile.mobile || 'N/A';
            document.getElementById('profileEmail').textContent = profile.email || 'N/A';
            document.getElementById('profileVehicle').textContent = 
                profile.vehicle_type ? profile.vehicle_type.charAt(0).toUpperCase() + profile.vehicle_type.slice(1) : 'N/A';
            document.getElementById('profileLicense').textContent = profile.license_number || 'DL04-2020-1234567';
            
            // Format and display dates
            if (profile.created_at) {
                const joinDate = new Date(profile.created_at);
                document.getElementById('profileJoiningDate').textContent = 
                    joinDate.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
            }
            
            if (profile.last_login_at) {
                const lastLogin = new Date(profile.last_login_at);
                document.getElementById('profileLastLogin').textContent = 
                    lastLogin.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
            }
        }
        
        // Function to open edit profile modal and load data
        function openEditProfileModal() {
            // Close profile modal
            closeProfileModal();
            
            // Open edit profile modal
            const modal = document.getElementById('editProfileModal');
            modal.classList.add('active');
            
            // Clear any previous messages
            const messageBox = document.getElementById('editProfileMessage');
            messageBox.style.display = 'none';
            
            // Clear all error messages
            clearAllEditFormErrors();
            
            // Load current profile data into form
            if (userProfileData) {
                document.getElementById('editName').value = userProfileData.name || '';
                document.getElementById('editPhone').value = userProfileData.number || userProfileData.mobile || '';
                document.getElementById('editEmail').value = userProfileData.email || '';
                document.getElementById('editLicense').value = userProfileData.license_number || '';
                
                // Set vehicle type
                if (userProfileData.vehicle_type) {
                    document.getElementById('editVehicleType').value = userProfileData.vehicle_type;
                }
            }
        }
        
        // Function to close edit profile modal
        function closeEditProfileModal() {
            document.getElementById('editProfileModal').classList.remove('active');
        }
        
        // Function to open change password modal
        function openChangePasswordModal() {
            // Close edit profile modal
            closeEditProfileModal();
            
            // Open change password modal
            const modal = document.getElementById('changePasswordModal');
            modal.classList.add('active');
            
            // Clear any previous messages
            const messageBox = document.getElementById('changePasswordMessage');
            messageBox.style.display = 'none';
            
            // Clear all error messages
            clearAllChangePasswordFormErrors();
            
            // Clear all password fields
            document.getElementById('changeOldPassword').value = '';
            document.getElementById('changeNewPassword').value = '';
            document.getElementById('changeConfirmPassword').value = '';
        }
        
        // Function to close change password modal
        function closeChangePasswordModal() {
            document.getElementById('changePasswordModal').classList.remove('active');
        }
        
        // Function to toggle password visibility
        function togglePasswordVisibility(inputId, toggleButton) {
            const input = document.getElementById(inputId);
            const eyeIcon = toggleButton.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
        
        // Helper function to clear all edit form errors
        function clearAllEditFormErrors() {
            const errorElements = document.querySelectorAll('#editProfileForm .error-message');
            errorElements.forEach(element => {
                element.textContent = '';
            });
            
            const inputElements = document.querySelectorAll('#editProfileForm .form-control');
            inputElements.forEach(element => {
                element.classList.remove('error', 'success');
            });
        }
        
        // Helper function to clear all change password form errors
        function clearAllChangePasswordFormErrors() {
            const errorElements = document.querySelectorAll('#changePasswordForm .error-message');
            errorElements.forEach(element => {
                element.textContent = '';
            });
            
            const inputElements = document.querySelectorAll('#changePasswordForm .form-control');
            inputElements.forEach(element => {
                element.classList.remove('error', 'success');
            });
        }
        
        // Helper function to get initials from name
        function getInitials(name) {
            if (!name) return 'DB';
            return name
                .split(' ')
                .map(part => part[0])
                .join('')
                .toUpperCase()
                .substring(0, 2);
        }
        
        // Function to toggle online/offline status
        function toggleStatus() {
            const toggle = document.getElementById('onlineToggle');
            const statusText = document.getElementById('statusText');
            
            if (toggle.checked) {
                statusText.textContent = "Online";
                statusText.className = "status-text active";
                alert("You are now online and ready to accept orders!");
            } else {
                statusText.textContent = "Offline";
                statusText.className = "status-text inactive";
                alert("You are now offline. You won't receive new orders.");
            }
        }
        
        // Function to open profile modal
        async function openProfileModal() {
            const modal = document.getElementById('profileModal');
            modal.classList.add('active');
            
            // If we already have profile data, use it
            if (userProfileData) {
                updateProfileModalWithData(userProfileData);
            } else {
                // Otherwise fetch fresh data
                try {
                    const profile = await fetchDeliveryBoyProfile();
                    if (profile) {
                        userProfileData = profile;
                        updateProfileModalWithData(profile);
                    } else {
                        document.getElementById('profileName').textContent = 'Error loading profile';
                    }
                } catch (error) {
                    console.error('Error loading profile:', error);
                    document.getElementById('profileName').textContent = 'Error loading profile';
                }
            }
        }
        
        // Function to close profile modal
        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('active');
        }
        
        // Function to logout using API
        function logout() {
            if (confirm("Are you sure you want to logout?")) {
                // Call logout API
                const token = getAuthToken();
                fetch('http://127.0.0.1:8000/api/delivery-boy/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                .then(data => {
                    if (data.flag === 1) {
                        // Clear the stored token and user data
                        localStorage.removeItem('deliveryAuthToken');
                        localStorage.removeItem('deliveryUser');
                        localStorage.removeItem('rememberedEmail');
                        
                        alert("Logged out successfully!");
                        // Redirect to login page
                        window.location.href = "/delivery-boy-login";
                    } else {
                        alert("Logout failed. Please try again.");
                    }
                }).catch(error => {
                    console.error('Logout error:', error);
                    alert("Logout failed. Please try again.");
                });
            }
        }
        
        // Form validation for edit profile
function validateEditProfileForm() {
    let isValid = true;
    let isAnyFieldFilled = false;

    clearAllEditFormErrors();

    // Name validation (only if filled)
    const nameInput = document.getElementById('editName');
    const name = nameInput.value.trim();
    if (name) {
        isAnyFieldFilled = true;
        if (name.length < 2) {
            document.getElementById('editNameError').textContent = 'Name must be at least 2 characters';
            nameInput.classList.add('error');
            isValid = false;
        } else {
            nameInput.classList.add('success');
        }
    }

    // Phone validation (only if filled)
    const phoneInput = document.getElementById('editPhone');
    const phone = phoneInput.value.trim();
    const phoneRegex = /^[0-9]{10}$/;
    if (phone) {
        isAnyFieldFilled = true;
        if (!phoneRegex.test(phone)) {
            document.getElementById('editPhoneError').textContent = 'Please enter a valid 10-digit phone number';
            phoneInput.classList.add('error');
            isValid = false;
        } else {
            phoneInput.classList.add('success');
        }
    }

    // Email validation (only if filled)
    const emailInput = document.getElementById('editEmail');
    const email = emailInput.value.trim();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email) {
        isAnyFieldFilled = true;
        if (!emailRegex.test(email)) {
            document.getElementById('editEmailError').textContent = 'Please enter a valid email address';
            emailInput.classList.add('error');
            isValid = false;
        } else {
            emailInput.classList.add('success');
        }
    }

    // Vehicle type validation (only if selected)
    const vehicleInput = document.getElementById('editVehicleType');
    const vehicleType = vehicleInput.value;
    if (vehicleType) {
        isAnyFieldFilled = true;
        vehicleInput.classList.add('success');
    }

    // License validation (only if filled)
    const licenseInput = document.getElementById('editLicense');
    const license = licenseInput.value.trim();
    if (license) {
        isAnyFieldFilled = true;
        if (license.length < 5) {
            document.getElementById('editLicenseError').textContent = 'License number must be at least 5 characters';
            licenseInput.classList.add('error');
            isValid = false;
        } else {
            licenseInput.classList.add('success');
        }
    }

    // At least one field must be updated
    if (!isAnyFieldFilled) {
        alert('Please update at least one field');
        return false;
    }

    return isValid;
}

        
        // Form validation for change password
        function validateChangePasswordForm() {
            let isValid = true;
            clearAllChangePasswordFormErrors();
            
            // Old password validation
            const oldPassword = document.getElementById('changeOldPassword').value;
            if (!oldPassword) {
                document.getElementById('changeOldPasswordError').textContent = 'Old password is required';
                document.getElementById('changeOldPassword').classList.add('error');
                isValid = false;
            } else {
                document.getElementById('changeOldPassword').classList.add('success');
            }
            
            // New password validation
            const newPassword = document.getElementById('changeNewPassword').value;
            if (!newPassword) {
                document.getElementById('changeNewPasswordError').textContent = 'New password is required';
                document.getElementById('changeNewPassword').classList.add('error');
                isValid = false;
            } else if (newPassword.length < 6) {
                document.getElementById('changeNewPasswordError').textContent = 'New password must be at least 6 characters';
                document.getElementById('changeNewPassword').classList.add('error');
                isValid = false;
            } else {
                document.getElementById('changeNewPassword').classList.add('success');
            }
            
            // Confirm password validation
            const confirmPassword = document.getElementById('changeConfirmPassword').value;
            if (!confirmPassword) {
                document.getElementById('changeConfirmPasswordError').textContent = 'Please confirm your new password';
                document.getElementById('changeConfirmPassword').classList.add('error');
                isValid = false;
            } else if (newPassword !== confirmPassword) {
                document.getElementById('changeConfirmPasswordError').textContent = 'Passwords do not match';
                document.getElementById('changeConfirmPassword').classList.add('error');
                isValid = false;
            } else {
                document.getElementById('changeConfirmPassword').classList.add('success');
            }
            
            return isValid;
        }
        
        // Function to show message in edit profile modal
        function showEditProfileMessage(message, type) {
            const messageBox = document.getElementById('editProfileMessage');
            messageBox.textContent = message;
            messageBox.className = `message-box ${type}`;
            messageBox.style.display = 'flex';
            
            // Set icon based on type
            let icon = 'fa-info-circle';
            if (type === 'success') icon = 'fa-check-circle';
            if (type === 'error') icon = 'fa-exclamation-circle';
            
            messageBox.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span>`;
        }
        
        // Function to show message in change password modal
        function showChangePasswordMessage(message, type) {
            const messageBox = document.getElementById('changePasswordMessage');
            messageBox.textContent = message;
            messageBox.className = `message-box ${type}`;
            messageBox.style.display = 'flex';
            
            // Set icon based on type
            let icon = 'fa-info-circle';
            if (type === 'success') icon = 'fa-check-circle';
            if (type === 'error') icon = 'fa-exclamation-circle';
            
            messageBox.innerHTML = `<i class="fas ${icon}"></i><span>${message}</span>`;
        }
        
        // Handle edit profile form submission using API
        document.getElementById('editProfileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateEditProfileForm()) {
                showEditProfileMessage('Please fix all errors before submitting.', 'error');
                return;
            }
            
            // Get form data according to API format
            const formData = {
                name: document.getElementById('editName').value.trim(),
                mobile: document.getElementById('editPhone').value.trim(),
                email: document.getElementById('editEmail').value.trim(),
                vehicle_type: document.getElementById('editVehicleType').value,
                license_number: document.getElementById('editLicense').value.trim()
            };
            
            // Show loading state
            const submitBtn = document.getElementById('editProfileBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Saving...</span>';
            submitBtn.disabled = true;
            
            try {
                const token = getAuthToken();
                const response = await fetch('http://127.0.0.1:8000/api/delivery-boy/edit-profile', {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    // Update userProfileData with new values
                    if (userProfileData) {
                        userProfileData.name = formData.name;
                        userProfileData.mobile = formData.mobile;
                        userProfileData.email = formData.email;
                        userProfileData.vehicle_type = formData.vehicle_type;
                        userProfileData.license_number = formData.license_number;
                        
                        // Update header and profile modal
                        updateHeaderWithProfile(userProfileData);
                        updateProfileModalWithData(userProfileData);
                    }
                    
                    // Show success message
                    showEditProfileMessage(data.message || 'Profile updated successfully!', 'success');
                    
                    // Close modal after 2 seconds
                    setTimeout(() => {
                        closeEditProfileModal();
                    }, 2000);
                } else {
                    // Error
                    showEditProfileMessage(data.message || 'Failed to update profile. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Error updating profile:', error);
                showEditProfileMessage('Failed to update profile. Please check your connection.', 'error');
            } finally {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
        
        // Handle change password form submission using API
        document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateChangePasswordForm()) {
                showChangePasswordMessage('Please fix all errors before submitting.', 'error');
                return;
            }
            
            // Get form data
            const formData = {
                old_password: document.getElementById('changeOldPassword').value,
                password: document.getElementById('changeNewPassword').value,
                password_confirmation: document.getElementById('changeConfirmPassword').value
            };
            
            // Show loading state
            const submitBtn = document.getElementById('changePasswordBtn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Updating...</span>';
            submitBtn.disabled = true;
            
            try {
                const token = getAuthToken();
                const response = await fetch('http://127.0.0.1:8000/api/delivery-boy/change-password', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    // Success
                    showChangePasswordMessage(data.message || 'Password changed successfully!', 'success');
                    
                    // Close modal after 2 seconds
                    setTimeout(() => {
                        closeChangePasswordModal();
                        // Clear form
                        document.getElementById('changePasswordForm').reset();
                        // Open edit profile modal again
                        openEditProfileModal();
                    }, 2000);
                } else {
                    // Error
                    showChangePasswordMessage(data.message || 'Failed to change password. Please try again.', 'error');
                }
            } catch (error) {
                console.error('Error changing password:', error);
                showChangePasswordMessage('Failed to change password. Please check your connection.', 'error');
            } finally {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
        
        // Function to open order details modal and fetch data from API
        function openOrderDetails(orderId) {
            currentOrderId = orderId;
            const modal = document.getElementById('orderDetailsModal');
            modal.classList.add('active');
            
            // Reset OTP section
            document.getElementById('otpSection').classList.remove('active');
            
            // Reset OTP inputs
            const otpInputs = document.querySelectorAll('.otp-input');
            otpInputs.forEach(input => {
                input.value = '';
                input.classList.remove('valid', 'invalid');
            });
            
            // Reset OTP message
            document.getElementById('otpMessage').style.display = 'none';
            
            // Reset timer
            otpTimeLeft = 120;
            document.getElementById('otpTimer').textContent = '02:00';
            if (otpTimerInterval) {
                clearInterval(otpTimerInterval);
            }
            
            // Fetch order details from API
            fetchOrderDetails(orderId);
        }
        
        // Function to close order details modal
        function closeOrderDetails() {
            document.getElementById('orderDetailsModal').classList.remove('active');
            if (otpTimerInterval) {
                clearInterval(otpTimerInterval);
            }
        }
        
        // Function to fetch order details from API
        async function fetchOrderDetails(orderId) {
            try {
                // Show loading state
                document.getElementById('orderIdDisplay').textContent = `Order #${orderId}`;
                document.getElementById('customerName').textContent = "Loading...";
                document.getElementById('customerPhone').textContent = "Loading...";
                document.getElementById('orderDate').textContent = "Loading...";
                document.getElementById('paymentMethod').textContent = "Loading...";
                document.getElementById('deliveryAddress').textContent = "Loading...";
                document.getElementById('orderTotal').textContent = "₹0";
                document.getElementById('itemsList').innerHTML = '<div class="loading">Loading items...</div>';
                
                // Fetch order details from API
                const response = await fetch(`http://127.0.0.1:8000/api/orderdetails/${orderId}`);
                const data = await response.json();
                
                if (data.flag === 1) {
                    currentOrderData = data.data;
                    const order = data.data;
                    
                    // Display order details
                    document.getElementById('orderIdDisplay').textContent = `Order #${order.order_number}`;
                    document.getElementById('customerName').textContent = order.name;
                    document.getElementById('customerPhone').textContent = order.phone_number;
                    
                    // Format date
                    const orderDate = new Date(order.created_at);
                    const formattedDate = orderDate.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                    document.getElementById('orderDate').textContent = formattedDate;
                    
                    // Set payment method
                    document.getElementById('paymentMethod').textContent = 
                        order.payment_method === 'cod' ? 'Cash on Delivery' : 'Prepaid';
                    
                    document.getElementById('deliveryAddress').textContent = order.address;
                    document.getElementById('orderTotal').textContent = `₹${order.total_amount}`;
                    
                    // Create mock email for demo
                    document.getElementById('customerEmail').textContent = 
                        `${order.name.replace(/\s/g, '').toLowerCase()}@example.com`;
                    
                    // Update order status badge
                    updateOrderStatusBadge(order.order_status);
                    
                    // Update order items list
                    updateOrderItems(order.order_items);
                    
                    // Update action buttons based on order status
                    updateActionButtons(order.order_status);
                    
                } else {
                    alert('Failed to load order details. Please try again.');
                    closeOrderDetails();
                }
            } catch (error) {
                console.error('Error fetching order details:', error);
                alert('Error loading order details. Please check your connection.');
                closeOrderDetails();
            }
        }
        
        // Function to update order status badge
        function updateOrderStatusBadge(orderStatus) {
            const statusBadge = document.getElementById('orderStatusBadge');
            statusBadge.textContent = orderStatus.charAt(0).toUpperCase() + orderStatus.slice(1);
            
            // Set appropriate badge class based on status
            if (orderStatus === 'pending' || orderStatus === 'confirmed') {
                statusBadge.className = "order-status-badge pending";
            } else if (orderStatus === 'pickup') {
                statusBadge.className = "order-status-badge accepted";
            } else if (orderStatus === 'out_for_delivery') {
                statusBadge.className = "order-status-badge accepted";
            } else if (orderStatus === 'delivered') {
                statusBadge.className = "order-status-badge delivered";
            } else {
                statusBadge.className = "order-status-badge pending";
            }
        }
        
        // Function to update order items list
        function updateOrderItems(orderItems) {
            const itemsList = document.getElementById('itemsList');
            
            // Clear existing items
            itemsList.innerHTML = '';
            
            // Check if there are items
            if (!orderItems || orderItems.length === 0) {
                itemsList.innerHTML = '<div class="loading">No items found</div>';
                return;
            }
            
            // Add each item to the list
            orderItems.forEach(item => {
                const itemRow = document.createElement('div');
                itemRow.className = 'item-row';
                
                itemRow.innerHTML = `
                    <div class="item-name">${item.product_name}</div>
                    <div class="item-qty">x ${item.quantity}</div>
                    <div class="item-price">₹${item.total}</div>
                `;
                
                itemsList.appendChild(itemRow);
            });
        }
        
        // Function to update action buttons based on order status
        function updateActionButtons(orderStatus) {
            const acceptBtn = document.getElementById('acceptBtn');
            const rejectBtn = document.getElementById('rejectBtn');
            const outForDeliveryBtn = document.getElementById('outForDeliveryBtn');
            const sendOtpBtn = document.getElementById('sendOtpBtn');
            const actionButtons = document.getElementById('orderActionButtons');
            
            // Hide all buttons first
            acceptBtn.style.display = 'none';
            rejectBtn.style.display = 'none';
            outForDeliveryBtn.style.display = 'none';
            sendOtpBtn.style.display = 'none';
            
            // Show appropriate buttons based on status
            if (orderStatus === 'pending' || orderStatus === 'confirmed') {
                acceptBtn.style.display = 'block';
                rejectBtn.style.display = 'block';
            } else if (orderStatus === 'pickup') {
                outForDeliveryBtn.style.display = 'block';
                sendOtpBtn.style.display = 'block';
            } else if (orderStatus === 'out_for_delivery') {
                sendOtpBtn.style.display = 'block';
            } else if (orderStatus === 'delivered') {
                // All buttons hidden for delivered orders
                actionButtons.innerHTML = `
                    <button class="btn btn-success btn-full" disabled>
                        <i class="fas fa-check-circle"></i>
                        <span>Already Delivered</span>
                    </button>
                `;
            }
        }
        
        // Function to accept order using API
        async function acceptOrder() {
            if (confirm("Accept this order for delivery?")) {
                try {
                    const token = getAuthToken();
                    const response = await fetch('http://127.0.0.1:8000/api/delivery/order/accept', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ order_id: currentOrderId })
                    });
                    
                    const data = await response.json();
                    
                    if (data.flag === 1) {
                        alert(data.message || "Order accepted successfully!");
                        
                        // Update UI
                        updateOrderStatusBadge('pickup');
                        updateActionButtons('pickup');
                        
                        // Update current order data
                        if (currentOrderData) {
                            currentOrderData.order_status = 'pickup';
                        }
                    } else {
                        alert(data.message || "Failed to accept order. Please try again.");
                    }
                } catch (error) {
                    console.error('Error accepting order:', error);
                    alert("Error accepting order. Please check your connection.");
                }
            }
        }
        
        // Function to reject order
        function rejectOrder() {
            if (confirm("Reject this order?")) {
                alert("Order rejected! It will be assigned to another delivery person.");
                closeOrderDetails();
                
                // In real app, update order status on server
                // Example: await updateOrderStatus(currentOrderId, 'rejected');
            }
        }
        
        // Function to mark order as out for delivery using API
        async function outForDelivery() {
            if (confirm("Mark this order as 'Out for Delivery'?")) {
                try {
                    const token = getAuthToken();
                    const response = await fetch('http://127.0.0.1:8000/api/delivery/order/out-for-delivery', {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ order_id: currentOrderId })
                    });
                    
                    const data = await response.json();
                    
                    if (data.flag === 1) {
                        alert(data.message || "Order marked as out for delivery!");
                        
                        // Update UI
                        updateOrderStatusBadge('out_for_delivery');
                        updateActionButtons('out_for_delivery');
                        
                        // Update current order data
                        if (currentOrderData) {
                            currentOrderData.order_status = 'out_for_delivery';
                        }
                    } else {
                        alert(data.message || "Failed to update order status. Please try again.");
                    }
                } catch (error) {
                    console.error('Error updating order status:', error);
                    alert("Error updating order status. Please check your connection.");
                }
            }
        }
        
        // Function to send OTP using API
        async function sendOTP() {
            try {
                const token = getAuthToken();
                const response = await fetch('http://127.0.0.1:8000/api/delivery/order/send-otp', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ order_id: currentOrderId })
                });
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    // Show OTP section
                    document.getElementById('otpSection').classList.add('active');
                    document.getElementById('sendOtpBtn').style.display = 'none';
                    
                    // Start OTP timer
                    startOTPTimer();
                    
                    // Show OTP message
                    const otpMessage = document.getElementById('otpMessage');
                    otpMessage.className = "otp-message info";
                    otpMessage.innerHTML = `<i class="fas fa-info-circle"></i> ${data.message || 'OTP sent to customer.'}`;
                    otpMessage.style.display = 'block';
                    
                    // Auto-focus first OTP input
                    setTimeout(() => {
                        const otpInputs = document.querySelectorAll('.otp-input');
                        if (otpInputs.length > 0) {
                            otpInputs[0].focus();
                        }
                    }, 100);
                } else {
                    alert(data.message || "Failed to send OTP. Please try again.");
                }
            } catch (error) {
                console.error('Error sending OTP:', error);
                alert("Error sending OTP. Please check your connection.");
            }
        }
        
        // Function to start OTP timer
        function startOTPTimer() {
            otpTimeLeft = 120; // Reset to 2 minutes
            
            if (otpTimerInterval) {
                clearInterval(otpTimerInterval);
            }
            
            otpTimerInterval = setInterval(() => {
                otpTimeLeft--;
                
                const minutes = Math.floor(otpTimeLeft / 60);
                const seconds = otpTimeLeft % 60;
                
                document.getElementById('otpTimer').textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (otpTimeLeft <= 0) {
                    clearInterval(otpTimerInterval);
                    const otpMessage = document.getElementById('otpMessage');
                    otpMessage.className = "otp-message error";
                    otpMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> OTP has expired! Please resend.';
                    otpMessage.style.display = 'block';
                }
            }, 1000);
        }
        
        // Function to resend OTP
        async function resendOTP() {
            // Reset OTP inputs
            const otpInputs = document.querySelectorAll('.otp-input');
            otpInputs.forEach(input => {
                input.value = '';
                input.classList.remove('valid', 'invalid');
            });
            
            // Call send OTP API again
            try {
                const token = getAuthToken();
                const response = await fetch('http://127.0.0.1:8000/api/delivery/order/send-otp', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ order_id: currentOrderId })
                });
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    // Reset timer
                    startOTPTimer();
                    
                    // Show message
                    const otpMessage = document.getElementById('otpMessage');
                    otpMessage.className = "otp-message info";
                    otpMessage.innerHTML = `<i class="fas fa-info-circle"></i> ${data.message || 'New OTP sent to customer.'}`;
                    otpMessage.style.display = 'block';
                    
                    // Auto-focus first OTP input
                    setTimeout(() => {
                        const otpInputs = document.querySelectorAll('.otp-input');
                        if (otpInputs.length > 0) {
                            otpInputs[0].focus();
                        }
                    }, 100);
                } else {
                    alert(data.message || "Failed to resend OTP. Please try again.");
                }
            } catch (error) {
                console.error('Error resending OTP:', error);
                alert("Error resending OTP. Please check your connection.");
            }
        }
        
        // Function to verify OTP using API
        async function verifyOTP() {
            // Get entered OTP
            const otpInputs = document.querySelectorAll('.otp-input');
            let enteredOTP = '';
            otpInputs.forEach(input => {
                enteredOTP += input.value;
            });
            
            // Validate OTP
            const otpMessage = document.getElementById('otpMessage');
            
            if (enteredOTP.length !== 6) {
                otpMessage.className = "otp-message error";
                otpMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter 6-digit OTP.';
                otpMessage.style.display = 'block';
                return;
            }
            
            try {
                const token = getAuthToken();
                const response = await fetch('http://127.0.0.1:8000/api/delivery/order/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        order_id: currentOrderId,
                        otp: enteredOTP 
                    })
                });
                
                const data = await response.json();
                
                if (data.flag === 1) {
                    // OTP verified successfully
                    otpMessage.className = "otp-message success";
                    otpMessage.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message || 'OTP verified successfully!'}`;
                    otpMessage.style.display = 'block';
                    
                    // Mark OTP inputs as valid
                    otpInputs.forEach(input => {
                        input.classList.add('valid');
                        input.classList.remove('invalid');
                    });
                    
                    // Update order status
                    const statusBadge = document.getElementById('orderStatusBadge');
                    statusBadge.className = "order-status-badge delivered";
                    statusBadge.textContent = "Delivered";
                    
                    // Update action buttons
                    const actionButtons = document.getElementById('orderActionButtons');
                    actionButtons.innerHTML = `
                        <button class="btn btn-success btn-full" disabled>
                            <i class="fas fa-check-circle"></i>
                            <span>Order Delivered</span>
                        </button>
                    `;
                    
                    // Show success message
                    setTimeout(() => {
                        alert(data.message || "Order marked as delivered successfully!");
                        closeOrderDetails();
                        
                        // Update the table row status in UI
                        // You might want to refresh the order list here
                    }, 1500);
                    
                } else {
                    // Invalid OTP
                    otpMessage.className = "otp-message error";
                    otpMessage.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${data.message || 'Invalid OTP. Please try again.'}`;
                    otpMessage.style.display = 'block';
                    
                    // Mark OTP inputs as invalid
                    otpInputs.forEach(input => {
                        input.classList.add('invalid');
                        input.classList.remove('valid');
                    });
                }
            } catch (error) {
                console.error('Error verifying OTP:', error);
                alert("Error verifying OTP. Please check your connection.");
            }
        }
        
        // Function to move to next OTP input
        function moveToNext(current, next) {
            if (current.value.length >= 1) {
                const nextInput = document.querySelector(`.otp-input:nth-child(${next + 1})`);
                if (nextInput) {
                    nextInput.focus();
                }
            }
        }
        
        // Function to filter orders
        function filterOrders() {
            alert("Filtering orders...");
        }
        
        // Function to filter by time period
        function filterByTime() {
            alert("Filtering by time period...");
        }
        
        // New functions for scrolling
        function scrollToTop() {
            const tableContainer = document.getElementById('orderTableContainer');
            tableContainer.scrollTop = 0;
        }
        
        function scrollToBottom() {
            const tableContainer = document.getElementById('orderTableContainer');
            tableContainer.scrollTop = tableContainer.scrollHeight;
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', async function() {
            // Check if user is authenticated
            if (!isAuthenticated()) {
                // alert('Please login first');
                window.location.href = '/delivery-boy-login';
                return;
            }
            
            // Validate token with server
            const isValidToken = await validateToken();
            if (!isValidToken) {
                // redirectToLogin already called in validateToken
                return;
            }
            
            // Show/hide scroller indicator based on scroll position
            const tableContainer = document.getElementById('orderTableContainer');
            const scrollerIndicator = document.getElementById('scrollerIndicator');
            
            if (tableContainer) {
                tableContainer.addEventListener('scroll', function() {
                    // Hide indicator when user starts scrolling
                    scrollerIndicator.style.display = 'none';
                    
                    // Show indicator again if scrolled to top (for demonstration)
                    if (this.scrollTop === 0) {
                        setTimeout(() => {
                            if (this.scrollTop === 0 && window.innerWidth > 768) {
                                scrollerIndicator.style.display = 'block';
                            }
                        }, 1000);
                    }
                });
                
                // Initially show the indicator on desktop
                if (window.innerWidth > 768) {
                    scrollerIndicator.style.display = 'block';
                    
                    // Auto-hide indicator after 3 seconds
                    setTimeout(() => {
                        scrollerIndicator.style.display = 'none';
                    }, 3000);
                }
            }
            
            // Update order count
            const orderRows = document.querySelectorAll('.order-table tbody tr');
            document.getElementById('orderCount').textContent = orderRows.length;
            
            // Close modal when clicking outside
            document.getElementById('profileModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeProfileModal();
                }
            });
            
            document.getElementById('editProfileModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEditProfileModal();
                }
            });
            
            document.getElementById('changePasswordModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeChangePasswordModal();
                }
            });
            
            document.getElementById('orderDetailsModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeOrderDetails();
                }
            });
            
            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeProfileModal();
                    closeEditProfileModal();
                    closeChangePasswordModal();
                    closeOrderDetails();
                }
            });
            
            // Fetch and display user profile data
            try {
                const profile = await fetchDeliveryBoyProfile();
                if (profile) {
                    userProfileData = profile;
                    updateHeaderWithProfile(profile);
                } else {
                    console.error('Failed to load profile data');
                }
            } catch (error) {
                console.error('Error loading profile:', error);
            }
            
            // Fetch and display dashboard stats
            try {
                const stats = await fetchDashboardStats();
                if (stats) {
                    updateDashboardStats(stats);
                } else {
                    console.error('Failed to load dashboard stats');
                }
            } catch (error) {
                console.error('Error loading dashboard stats:', error);
            }
        });
    </script>
</body>
</html>