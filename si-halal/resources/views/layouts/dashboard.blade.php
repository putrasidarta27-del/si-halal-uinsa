<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI-HALAL • LPH UINSA')</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Lenis Smooth Scroll CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.css">
    
    <style>
        :root {
            --primary-green: #103F35;
            --primary-dark: #1D4B3D;
            --active-green: #285B47;
            --accent-gold: #D3AF61;
            --accent-gold-light: #FAF2DE;
            --accent-gold-text: #997323;
            --bg-light: #F5F8F7;
            --bg-card: #FFFFFF;
            --border-card: #E4EAE6;
            --border-light: #E5EBE6;
            --border-row: #EDF1EA;
            --text-dark: #1B3529;
            --text-title: #203D2E;
            --text-regular: #203B2E;
            --text-muted: #6A7C70;
            --text-muted-light: #7B897E;
            --text-sidebar-muted: #BDD0C8;
            --text-sidebar-nav: #C5D6CE;
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 248px;
            background-color: var(--primary-green);
            color: #FFFFFF;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 25px 24px 20px 24px;
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .sidebar-gold-bar {
            width: 3px;
            height: 45px;
            background-color: var(--accent-gold);
            border-radius: 2px;
            flex-shrink: 0;
            margin-top: 4px;
        }

        .sidebar-brand-title {
            font-size: 23px;
            font-weight: 700;
            line-height: 33px;
            color: #FFFFFF;
        }

        .sidebar-brand-sub {
            font-size: 10px;
            font-weight: 500;
            line-height: 15px;
            color: var(--text-sidebar-muted);
        }

        .sidebar-divider {
            height: 1px;
            background-color: #31594C;
            margin: 0 24px 18px 24px;
        }

        .sidebar-section-title {
            font-size: 10px;
            font-weight: 600;
            line-height: 15px;
            letter-spacing: 0.05em;
            color: #94B0A3;
            padding: 0 24px 10px 24px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
        }

        .sidebar-nav-item a {
            display: flex;
            align-items: center;
            height: 42px;
            padding: 0 12px;
            border-radius: 8px;
            position: relative;
            transition: all 0.15s ease-in-out;
            color: var(--text-sidebar-nav);
            font-size: 12px;
            font-weight: 500;
            line-height: 17px;
        }

        .sidebar-nav-item a:hover {
            background-color: rgba(40, 91, 71, 0.4);
            color: #FFFFFF;
        }

        .sidebar-nav-item.active a {
            background-color: var(--active-green);
            color: #FFFFFF;
            font-weight: 600;
        }

        .sidebar-nav-item.active .active-indicator {
            position: absolute;
            left: 0;
            top: 11px;
            width: 3px;
            height: 20px;
            background-color: #DBB968;
            border-radius: 2px;
        }

        .sidebar-nav-icon {
            width: 19px;
            height: 19px;
            margin-right: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-nav-badge {
            margin-left: auto;
            background-color: #D5B467;
            color: #183F31;
            font-size: 11px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 5px;
            line-height: 16px;
        }

        .sidebar-bottom {
            padding: 16px;
            margin-top: auto;
        }

        .sidebar-help-card {
            background-color: var(--primary-dark);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            position: relative;
            margin-bottom: 12px;
        }

        .sidebar-help-top {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .sidebar-help-title {
            font-size: 12px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .sidebar-help-sub {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11px;
            color: #B7CFC1;
        }

        .sidebar-footer-text {
            font-size: 10px;
            color: #9BB8A9;
            padding: 0 8px;
            line-height: 15px;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            margin-left: 248px;
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header Styling */
        .header {
            height: 88px;
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .header-title-box h1 {
            font-size: 20px;
            font-weight: 600;
            line-height: 29px;
            color: #1C342A;
        }

        .header-title-box p {
            font-size: 11px;
            font-weight: 400;
            line-height: 16px;
            color: #6E8075;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-search {
            width: 300px;
            height: 42px;
            background-color: #F6F8F6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 14px;
            gap: 10px;
        }

        .header-search input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 11px;
            color: var(--text-dark);
            width: 100%;
            font-family: inherit;
        }

        .header-search input::placeholder {
            color: #819087;
        }

        .header-bell {
            position: relative;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
        }

        .header-bell-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 6px;
            height: 6px;
            background-color: #C7A354;
            border-radius: 50%;
        }

        .header-divider {
            width: 1px;
            height: 34px;
            background-color: #E1E8E3;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            cursor: pointer;
            user-select: none;
            padding: 6px 8px;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .header-profile:hover {
            background-color: #F6F8F6;
        }

        .header-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background-color: #EAF2EC;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .header-user-info {
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .header-user-name {
            font-size: 12px;
            font-weight: 600;
            line-height: 17px;
            color: #203A2D;
        }

        .header-user-role {
            font-size: 10px;
            font-weight: 400;
            line-height: 15px;
            color: #7B897E;
        }

        .header-chevron {
            width: 17px;
            height: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
        }

        /* User Dropdown Menu */
        .profile-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 220px;
            background: #FFFFFF;
            border: 1px solid var(--border-card);
            border-radius: 10px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            padding: 8px 0;
            display: none;
            z-index: 200;
        }

        .profile-dropdown.show {
            display: block;
        }

        .profile-dropdown-header {
            padding: 8px 16px 10px 16px;
            border-bottom: 1px solid var(--border-light);
            margin-bottom: 4px;
        }

        .profile-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            font-size: 12px;
            color: var(--text-dark);
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.15s;
        }

        .profile-dropdown-item:hover {
            background-color: #F5F8F7;
            color: #B91C1C;
        }

        /* Content Area */
        .content {
            padding: 24px 32px 40px 32px;
            flex-grow: 1;
        }

        /* Welcome Banner */
        .welcome-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .welcome-text h2 {
            font-size: 25px;
            font-weight: 600;
            line-height: 36px;
            color: #1B3529;
        }

        .welcome-text p {
            font-size: 12px;
            font-weight: 400;
            line-height: 17px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .date-badge {
            background-color: #FFFFFF;
            border-radius: 7px;
            height: 36px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--border-card);
            font-size: 12px;
            font-weight: 500;
            color: #435E4D;
        }

        /* Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        .stat-card {
            background-color: #FFFFFF;
            border: 1px solid #E3EAE5;
            border-radius: 10px;
            height: 102px;
            padding: 14px 18px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .stat-card-title {
            font-size: 12px;
            font-weight: 500;
            line-height: 17px;
            color: #677B6D;
        }

        .stat-card-number {
            font-size: 29px;
            font-weight: 600;
            line-height: 38px;
            color: #203D2E;
        }

        .stat-card-sub {
            font-size: 10px;
            font-weight: 400;
            line-height: 15px;
            color: #869287;
        }

        .stat-card-icon {
            position: absolute;
            right: 18px;
            top: 17px;
            width: 37px;
            height: 37px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Shared Card Component */
        .card {
            background: #FFFFFF;
            border: 1px solid var(--border-card);
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }

        .card-header-clean {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-title-group h3 {
            font-size: 15px;
            font-weight: 600;
            line-height: 22px;
            color: #203B2E;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 11px;
            font-weight: 400;
            line-height: 16px;
            color: #7B8B7F;
            margin-top: 2px;
        }

        .card-badge {
            background-color: #EFF4EE;
            color: #386346;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 5px;
        }

        /* Clean & Custom Table Styles */
        .table-container,
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table.clean-table,
        table.table-custom,
        table.custom-table,
        table.table-revisi,
        table.table-akun,
        table.paper-table,
        table.riwayat-table,
        table.lap-table,
        table.table-perbandingan,
        table.table,
        .card table,
        .table-responsive table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table.clean-table thead tr,
        table.table-custom thead tr,
        table.custom-table thead tr,
        table.table-revisi thead tr,
        table.table-akun thead tr,
        table.paper-table thead tr,
        table.riwayat-table thead tr,
        table.lap-table thead tr,
        table.table-perbandingan thead tr,
        table.table thead tr,
        .card table thead tr,
        .table-responsive table thead tr {
            background-color: #F5F8F4;
            height: 38px;
        }

        table.clean-table thead th,
        table.table-custom thead th,
        table.custom-table thead th,
        table.table-revisi thead th,
        table.table-akun thead th,
        table.paper-table thead th,
        table.riwayat-table thead th,
        table.lap-table thead th,
        table.table-perbandingan thead th,
        table.table thead th,
        .card table thead th,
        .table-responsive table thead th {
            font-size: 11px;
            font-weight: 600;
            line-height: 15px;
            color: #7B8A7D;
            padding: 10px 16px;
            border: none;
            border-bottom: 1px solid #EDF1EA;
        }

        table.clean-table tbody tr,
        table.table-custom tbody tr,
        table.custom-table tbody tr,
        table.table-revisi tbody tr,
        table.table-akun tbody tr,
        table.paper-table tbody tr,
        table.riwayat-table tbody tr,
        table.lap-table tbody tr,
        table.table-perbandingan tbody tr,
        table.table tbody tr,
        .card table tbody tr,
        .table-responsive table tbody tr {
            height: 44px;
            border-bottom: 1px solid #EDF1EA;
            transition: background 0.15s;
        }

        table.clean-table tbody tr:nth-child(even),
        table.table-custom tbody tr:nth-child(even),
        table.custom-table tbody tr:nth-child(even),
        table.table-revisi tbody tr:nth-child(even),
        table.table-akun tbody tr:nth-child(even),
        table.paper-table tbody tr:nth-child(even),
        table.riwayat-table tbody tr:nth-child(even),
        table.lap-table tbody tr:nth-child(even),
        table.table-perbandingan tbody tr:nth-child(even),
        table.table tbody tr:nth-child(even),
        .card table tbody tr:nth-child(even),
        .table-responsive table tbody tr:nth-child(even) {
            background-color: #FBFCFA;
        }

        table.clean-table tbody tr:hover,
        table.table-custom tbody tr:hover,
        table.custom-table tbody tr:hover,
        table.table-revisi tbody tr:hover,
        table.table-akun tbody tr:hover,
        table.paper-table tbody tr:hover,
        table.riwayat-table tbody tr:hover,
        table.lap-table tbody tr:hover,
        table.table-perbandingan tbody tr:hover,
        table.table tbody tr:hover,
        .card table tbody tr:hover,
        .table-responsive table tbody tr:hover {
            background-color: #F1F6F3;
        }

        table.clean-table td,
        table.table-custom td,
        table.custom-table td,
        table.table-revisi td,
        table.table-akun td,
        table.paper-table td,
        table.riwayat-table td,
        table.lap-table td,
        table.table-perbandingan td,
        table.table td,
        .card table td,
        .table-responsive table td {
            padding: 10px 16px;
            font-size: 12px;
            line-height: 18px;
            color: var(--text-dark);
            vertical-align: middle;
        }

        .btn-table-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 14px;
            background-color: #FFFFFF;
            border: 1px solid #D5E0D8;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #203B2E;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
        }

        .btn-table-action:hover {
            background-color: #103F35;
            color: #FFFFFF;
            border-color: #103F35;
        }

        /* Laravel & Custom Pagination Styling */
        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            font-size: 12px;
            color: #6A7C70;
        }

        nav[role="navigation"] .sm\:hidden,
        nav[role="navigation"] > div:first-child:not(:only-child) {
            display: none !important;
        }

        nav[role="navigation"] p.text-sm {
            display: none !important;
        }

        nav[role="navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
            vertical-align: middle;
            display: inline-block;
        }

        nav[role="navigation"] .flex {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        nav[role="navigation"] .hidden {
            display: flex !important;
        }

        nav[role="navigation"] .justify-between {
            justify-content: space-between;
        }

        nav[role="navigation"] .items-center {
            align-items: center;
        }

        nav[role="navigation"] span.relative,
        nav[role="navigation"] a.relative {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1px solid #D5E0D8;
            background-color: #FFFFFF;
            color: #203B2E;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            margin: 0 2px;
        }

        nav[role="navigation"] a.relative:hover {
            background-color: #F0F4F2;
            border-color: #103F35;
            color: #103F35;
        }

        nav[role="navigation"] span[aria-current="page"] span.relative,
        nav[role="navigation"] span.relative[aria-current="page"],
        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: #103F35 !important;
            border-color: #103F35 !important;
            color: #FFFFFF !important;
            font-weight: 600;
        }

        nav[role="navigation"] span[aria-disabled="true"] span.relative,
        nav[role="navigation"] span[aria-disabled="true"] > span {
            background-color: #F8FAF9;
            border-color: #E3EAE5;
            color: #A3B5AA;
            cursor: not-allowed;
        }

        .custom-pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 12px;
            border-radius: 6px;
            border: 1px solid #D5E0D8;
            background: #FFFFFF;
            color: #203B2E;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
        }
        .pagination-btn:hover:not(.disabled):not(.active) {
            background-color: #F0F4F2;
            border-color: #103F35;
            color: #103F35;
        }
        .pagination-btn.active {
            background-color: #103F35;
            border-color: #103F35;
            color: #FFFFFF;
            font-weight: 600;
        }
        .pagination-btn.disabled {
            background-color: #F8FAF9;
            border-color: #E3EAE5;
            color: #A3B5AA;
            cursor: not-allowed;
        }
        .pagination-ellipsis {
            color: #6A7C70;
            padding: 0 4px;
        }

        .code-reg {
            color: #54735B;
            font-weight: 500;
        }

        .biz-name {
            font-weight: 500;
            color: #334D3B;
        }

        .product-name {
            color: #7B897C;
        }

        .date-col {
            color: #7B897C;
        }

        /* Status Pills */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 500;
            line-height: 15px;
            width: fit-content;
        }

        .status-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
        }

        .status-selesai {
            background-color: #EDF5EE;
            color: #41805A;
        }
        .status-selesai .status-dot { background-color: #41805A; }

        .status-sedang-diperiksa {
            background-color: #EDF4F8;
            color: #527E91;
        }
        .status-sedang-diperiksa .status-dot { background-color: #527E91; }

        .status-menunggu-verifikasi {
            background-color: #FBF3DF;
            color: #9C772E;
        }
        .status-menunggu-verifikasi .status-dot { background-color: #9C772E; }

        .status-perlu-revisi, .status-perlu-perbaikan {
            background-color: #FBEEE9;
            color: #AB715B;
        }
        .status-perlu-revisi .status-dot, .status-perlu-perbaikan .status-dot { background-color: #AB715B; }

        .status-ditugaskan {
            background-color: #FAF2DE;
            color: #89661E;
        }
        .status-ditugaskan .status-dot { background-color: #89661E; }

        /* Action Buttons / Badges in Table */
        .btn-action-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 5px;
            color: #2B6948;
            background: transparent;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-action-pill:hover {
            background-color: #EAF2EC;
        }

        .btn-action-primary {
            background-color: #103F35;
            color: #FFFFFF;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-action-primary:hover {
            background-color: #175246;
        }

        .btn-action-secondary {
            background-color: #F5F8F4;
            color: #2B6948;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
            border: 1px solid #E1E8DF;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-action-secondary:hover {
            background-color: #EBF2EC;
        }

        /* Footer */
        .footer {
            margin-top: 24px;
            padding-top: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10px;
            color: #7C8B80;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 72px;
            }
            .sidebar-brand-title, .sidebar-brand-sub, .sidebar-section-title, .sidebar-help-card, .sidebar-footer-text, .sidebar-nav-item span {
                display: none;
            }
            .main-wrapper {
                margin-left: 72px;
            }
            .sidebar-nav-item a {
                justify-content: center;
                padding: 0;
            }
            .sidebar-nav-icon {
                margin-right: 0;
            }
        }

        /* Lenis Smooth Scroll Styles */
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }
        .lenis.lenis-stopped {
            overflow: hidden;
        }
        .lenis.lenis-scrolling iframe {
            pointer-events: none;
        }

        /* GSAP Word-by-Word Title Reveal Styles */
        .gsap-title-word-wrap {
            display: inline-block;
            overflow: hidden;
            vertical-align: top;
            line-height: inherit;
        }
        .gsap-title-word {
            display: inline-block;
            will-change: transform, opacity;
        }

        /* Motion Card Transitions */
        .stat-card,
        .content-card,
        .table-card,
        .data-card,
        .filter-card,
        .summary-card,
        .action-item,
        .priority-item,
        [data-motion-card] {
            transition: box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
            will-change: transform, opacity;
        }
    </style>
    @yield('extra-css')
    @yield('styles')
    @yield('css')
    @stack('styles')
    @stack('css')
</head>
<body>

    <!-- Shared Sidebar -->
    @include('partials.sidebar')

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Shared Header -->
        @include('partials.header')

        <!-- Main Content -->
        <main class="content">
            @yield('content')
        </main>
    </div>

    <!-- External Animation & Smooth Scroll Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/motion@10.18.0/dist/motion.umd.js"></script>

    <!-- Main Animation Controller -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Profile dropdown toggle
            const profileToggle = document.getElementById('profileToggle');
            const profileDropdown = document.getElementById('profileDropdown');

            if (profileToggle && profileDropdown) {
                profileToggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('show');
                });

                document.addEventListener('click', function (e) {
                    if (!profileToggle.contains(e.target)) {
                        profileDropdown.classList.remove('show');
                    }
                });
            }

            // 1. Inisialisasi Lenis Smooth Scroll
            initLenisSmoothScroll();

            // 2. Inisialisasi GSAP Judul Muncul Perkata saat Scroll
            initGsapWordTitles();

            // 3. Inisialisasi Motion untuk Animasi Masuk Card dan Hover
            initMotionCards();
        });

        /**
         * 1. LENIS SMOOTH SCROLL
         */
        function initLenisSmoothScroll() {
            if (typeof Lenis === 'undefined') return;

            window.lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                orientation: 'vertical',
                gestureOrientation: 'vertical',
                smoothWheel: true,
                wheelMultiplier: 1.0,
                touchMultiplier: 1.5,
            });

            // Sinkronisasi Lenis dengan GSAP ScrollTrigger
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                window.lenis.on('scroll', ScrollTrigger.update);

                gsap.ticker.add((time) => {
                    window.lenis.raf(time * 1000);
                });

                gsap.ticker.lagSmoothing(0);
            } else {
                function raf(time) {
                    window.lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);
            }
        }

        /**
         * 2. GSAP JUDUL MUNCUL PERKATA SAAT SCROLL
         */
        function initGsapWordTitles() {
            const titleSelectors = [
                '.welcome-box h2',
                '.welcome-title',
                '.header-title-box h1',
                '.page-header h1',
                '.page-header h2',
                '.content-card-title',
                '.table-title',
                '.section-title',
                '.stat-card-title',
                'h1:not(.no-gsap)',
                'h2:not(.no-gsap)',
                '[data-animate-title]'
            ];

            const headings = document.querySelectorAll(titleSelectors.join(', '));
            if (!headings || headings.length === 0) return;

            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
            }

            headings.forEach((heading) => {
                // Lewati elemen dalam modal, sidebar, header actions, table, form, nav, pagination
                if (heading.closest('.modal-logout-card, .modal-logout-backdrop, .modal, .profile-dropdown, .header-profile, [data-lenis-prevent], table, nav, form, .pagination')) return;
                if (heading.dataset.gsapSplit) return;
                heading.dataset.gsapSplit = 'true';

                const words = splitWordsForElement(heading);
                if (!words || words.length === 0) return;

                if (typeof gsap !== 'undefined') {
                    if (typeof ScrollTrigger !== 'undefined') {
                        gsap.fromTo(words,
                            {
                                y: '110%',
                                opacity: 0,
                                rotateX: -25
                            },
                            {
                                y: '0%',
                                opacity: 1,
                                rotateX: 0,
                                duration: 0.7,
                                ease: 'power3.out',
                                stagger: 0.05,
                                scrollTrigger: {
                                    trigger: heading,
                                    start: 'top 92%',
                                    toggleActions: 'play none none none',
                                    once: true
                                }
                            }
                        );
                    } else {
                        gsap.to(words, {
                            y: '0%',
                            opacity: 1,
                            rotateX: 0,
                            duration: 0.7,
                            ease: 'power3.out',
                            stagger: 0.05
                        });
                    }
                } else {
                    // Fallback CSS transition jika GSAP belum tersedia
                    words.forEach((w, i) => {
                        w.style.opacity = '1';
                        w.style.transform = 'translateY(0%)';
                        w.style.transition = `all 0.5s ease-out ${i * 0.05}s`;
                    });
                }
            });

            // Refresh ScrollTrigger setelah animasi judul dipasang
            if (typeof ScrollTrigger !== 'undefined') {
                setTimeout(() => {
                    ScrollTrigger.refresh();
                }, 400);
            }
        }

        /**
         * Helper untuk memecah teks judul menjadi perkata (word-by-word)
         */
        function splitWordsForElement(element) {
            const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT, null, false);
            const textNodes = [];
            let currentNode;
            while (currentNode = walker.nextNode()) {
                if (currentNode.nodeValue.trim().length > 0) {
                    textNodes.push(currentNode);
                }
            }

            const words = [];
            textNodes.forEach(node => {
                const parts = node.nodeValue.split(/(\s+)/);
                const fragment = document.createDocumentFragment();

                parts.forEach(part => {
                    if (/^\s+$/.test(part)) {
                        fragment.appendChild(document.createTextNode(part));
                    } else if (part.length > 0) {
                        const wrap = document.createElement('span');
                        wrap.className = 'gsap-title-word-wrap';

                        const word = document.createElement('span');
                        word.className = 'gsap-title-word';
                        word.textContent = part;
                        word.style.opacity = '0';
                        word.style.transform = 'translateY(110%) rotateX(-25deg)';

                        wrap.appendChild(word);
                        fragment.appendChild(wrap);
                        words.push(word);
                    }
                });

                node.parentNode.replaceChild(fragment, node);
            });

            return words;
        }

        /**
         * 3. MOTION UNTUK ANIMASI MASUK CARD DAN HOVER
         */
        function initMotionCards() {
            const cardSelectors = [
                '.stat-card',
                '.content-card',
                '.table-card',
                '.data-card',
                '.filter-card',
                '.summary-card',
                '.action-item',
                '.priority-item',
                '.middle-grid > div',
                '.auditor-bottom-grid > div',
                '[data-motion-card]'
            ];

            const cards = document.querySelectorAll(cardSelectors.join(', '));
            if (!cards || cards.length === 0) return;

            const motionLib = (typeof Motion !== 'undefined') ? Motion : (window.Motion || null);

            cards.forEach((card) => {
                if (card.dataset.motionInit) return;
                card.dataset.motionInit = 'true';

                // Initial state sebelum masuk viewport
                card.style.opacity = '0';
                card.style.transform = 'translateY(28px) scale(0.97)';

                // Interaksi Hover menggunakan Motion
                card.addEventListener('mouseenter', function () {
                    if (motionLib && motionLib.animate) {
                        motionLib.animate(
                            card,
                            {
                                transform: 'translateY(-4px) scale(1.008)',
                                boxShadow: '0 12px 24px -4px rgba(16, 63, 53, 0.12), 0 4px 8px -2px rgba(16, 63, 53, 0.06)'
                            },
                            { duration: 0.25, easing: 'ease-out' }
                        );
                    } else {
                        card.style.transform = 'translateY(-4px) scale(1.008)';
                        card.style.boxShadow = '0 12px 24px -4px rgba(16, 63, 53, 0.12), 0 4px 8px -2px rgba(16, 63, 53, 0.06)';
                    }
                });

                card.addEventListener('mouseleave', function () {
                    if (motionLib && motionLib.animate) {
                        motionLib.animate(
                            card,
                            {
                                transform: 'translateY(0px) scale(1)',
                                boxShadow: '0 1px 3px rgba(0, 0, 0, 0.04)'
                            },
                            { duration: 0.25, easing: 'ease-out' }
                        );
                    } else {
                        card.style.transform = 'translateY(0px) scale(1)';
                        card.style.boxShadow = '0 1px 3px rgba(0, 0, 0, 0.04)';
                    }
                });
            });

            // Animasi Masuk Card saat di-scroll ke viewport (InView)
            if (motionLib && motionLib.inView) {
                cards.forEach((card) => {
                    motionLib.inView(card, (info) => {
                        motionLib.animate(
                            info.target,
                            {
                                opacity: [0, 1],
                                transform: ['translateY(28px) scale(0.97)', 'translateY(0px) scale(1)']
                            },
                            {
                                duration: 0.55,
                                easing: [0.16, 1, 0.3, 1],
                                delay: 0.05
                            }
                        );
                    }, { amount: 0.08 });
                });
            } else {
                // Fallback menggunakan IntersectionObserver + Web Animations API jika Motion belum siap
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const target = entry.target;
                            obs.unobserve(target);
                            if (target.animate) {
                                const anim = target.animate([
                                    { opacity: 0, transform: 'translateY(28px) scale(0.97)' },
                                    { opacity: 1, transform: 'translateY(0px) scale(1)' }
                                ], {
                                    duration: 550,
                                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                                    fill: 'forwards'
                                });
                                anim.onfinish = () => {
                                    target.style.opacity = '1';
                                    target.style.transform = 'translateY(0px) scale(1)';
                                };
                            } else {
                                target.style.opacity = '1';
                                target.style.transform = 'translateY(0px) scale(1)';
                                target.style.transition = 'all 0.5s ease-out';
                            }
                        }
                    });
                }, { threshold: 0.08 });

                cards.forEach((card) => observer.observe(card));
            }
        }
    </script>
    @yield('extra-js')
    @yield('scripts')
    @yield('js')
    @stack('scripts')
    @stack('js')
</body>
</html>
