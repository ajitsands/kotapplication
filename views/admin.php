<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script>
        const _cur = '<?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?>'.toUpperCase().trim();
        window.PRICE_DECIMALS = ['BHD', 'KWD', 'OMR', 'IQD', 'JOD', 'TND', 'LYD'].includes(_cur) ? 3 : 2;
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | <?= htmlspecialchars($settings['restaurant_name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
    if (typeof $.fn.dataTable !== 'undefined') {
        $.extend(true, $.fn.dataTable.defaults, {
            headerCallback: function(thead) {
                $(thead).find('th').each(function() {
                    let text = $(this).text().toLowerCase().trim();
                    let keywords = ['price', 'cost', 'amount', 'profit', 'revenue', 'spent', 'balance', 'total'];
                    if (keywords.some(k => text.includes(k))) {
                        $(this).css('text-align', 'right');
                    }
                });
            },
            rowCallback: function(row) {
                let api = this.api();
                api.columns().every(function() {
                    let headerText = $(this.header()).text().toLowerCase().trim();
                    let keywords = ['price', 'cost', 'amount', 'profit', 'revenue', 'spent', 'balance', 'total'];
                    if (keywords.some(k => headerText.includes(k))) {
                        let cellNode = api.cell(row, this.index()).node();
                        if (cellNode) $(cellNode).css('text-align', 'right');
                    }
                });
            }
        });
    }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Ladda/1.0.6/ladda-themeless.min.css">
    <style>
        /* Toggle Switch CSS */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 44px;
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
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #ccc;
            transition: .3s;
            border-radius: 24px;
        }
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }
        input:checked + .toggle-slider {
            background-color: #10b981;
        }
        input:checked + .toggle-slider:before {
            transform: translateX(20px);
        }
        :root {
            --bg-color: #0b0f19;
            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.08);
            --primary-grad: linear-gradient(135deg, #6366f1, #a855f7);
            --text-color: #f3f4f6;
            --text-muted: #9ca3af;
            --accent-green: #10b981;
            --accent-orange: #f59e0b;
            --accent-red: #ef4444;
        }

        body.light-theme {
            --bg-color: #f3f4f6;
            --card-bg: rgba(255, 255, 255, 0.85);
            --card-border: rgba(0, 0, 0, 0.08);
            --text-color: #1f2937;
            --text-muted: #6b7280;
        }

        body.light-theme header {
            background: rgba(255, 255, 255, 0.85);
            border-bottom-color: rgba(0, 0, 0, 0.08);
        }

        body.light-theme .form-input, body.light-theme select, body.light-theme textarea {
            background: rgba(0, 0, 0, 0.03);
            color: #1f2937;
            border-color: rgba(0, 0, 0, 0.08);
        }

        body.light-theme .form-input:focus, body.light-theme select:focus, body.light-theme textarea:focus {
            background: rgba(0, 0, 0, 0.05);
            border-color: #a855f7;
        }

        body.light-theme th {
            color: #4b5563;
            border-bottom-color: rgba(0, 0, 0, 0.08);
        }

        body.light-theme td {
            border-bottom-color: rgba(0, 0, 0, 0.05);
        }

        body.light-theme .nav-link {
            color: #4b5563;
        }

        body.light-theme .nav-link:hover, body.light-theme .nav-link.active {
            color: #111827;
        }

        body.light-theme .btn-print {
            background: rgba(0, 0, 0, 0.03);
            border-color: rgba(0, 0, 0, 0.08);
            color: #1f2937;
        }

        body.light-theme .modal-content {
            background: #ffffff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        body.light-theme tr th {
            background: #e5e7eb;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 40%),
                radial-gradient(at 100% 0%, rgba(168, 85, 247, 0.1) 0px, transparent 40%);
            min-height: 100vh;
        }

        header {
            background: rgba(11, 15, 25, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-logo img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }

        .header-title {
            font-size: 20px;
            font-weight: 800;
            background: var(--primary-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-color);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--accent-red);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: var(--accent-red);
            color: white;
        }

        .container {
            max-width: 1600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* DataTables Custom Dark Theme Overrides */
        .dataTables_wrapper {
            color: var(--text-color) !important;
            margin-top: 15px;
        }
        
        .dataTables_wrapper .dataTables_length label {
            display: inline-flex !important;
            align-items: center !important;
            gap: 8px !important;
        }
        
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--card-border);
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--text-color);
            outline: none;
            display: inline-block !important;
            width: auto !important;
            margin: 0 !important;
        }

        body.light-theme .dataTables_wrapper .dataTables_length select,
        body.light-theme .dataTables_wrapper .dataTables_filter input {
            background: rgba(0, 0, 0, 0.03);
            border-color: rgba(0, 0, 0, 0.08);
            color: #1f2937;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #a855f7;
        }

        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color: var(--text-muted) !important;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-muted) !important;
            font-size: 13px;
            margin-top: 15px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-muted) !important;
            border: 1px solid var(--card-border) !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border-radius: 8px !important;
            padding: 5px 12px !important;
            transition: all 0.3s;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            color: white !important;
            background: var(--primary-grad) !important;
            border-color: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: white !important;
            background: var(--primary-grad) !important;
            border-color: transparent !important;
            font-weight: 700;
        }

        table.dataTable {
            border-collapse: collapse !important;
            width: 100% !important;
        }

        table.dataTable th, table.dataTable td {
            border-bottom: 1px solid var(--card-border) !important;
        }

        table.dataTable.no-footer {
            border-bottom: 1px solid var(--card-border) !important;
        }

        .dt-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .dt-header .dataTables_length,
        .dt-header .dataTables_filter {
            margin-bottom: 0 !important;
            float: none !important;
        }

        .dt-header .dataTables_filter label {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dt-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
        }

        .dt-footer .dataTables_info,
        .dt-footer .dataTables_paginate {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            float: none !important;
        }

        /* Tabs — content visibility */
        .tab-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Nav Dropdown */
        .nav-dropdown {
            position: relative;
        }

        .nav-dropdown-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 700;
            padding: 9px 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
            min-width: 210px;
        }

        .nav-dropdown-trigger:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.4);
        }

        .nav-dropdown-trigger .trigger-icon {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: var(--primary-grad);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .nav-dropdown-trigger .trigger-label {
            flex: 1;
            text-align: left;
        }

        .nav-dropdown-trigger .chevron {
            font-size: 10px;
            color: var(--text-muted);
            transition: transform 0.25s;
        }

        .nav-dropdown.open .chevron {
            transform: rotate(180deg);
        }

        .nav-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: rgba(17, 24, 39, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 8px;
            min-width: 250px;
            max-height: 85vh;
            overflow-y: auto;
            z-index: 500;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: dropdownFadeIn 0.2s ease;
        }

        body.light-theme .nav-dropdown-menu {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-dropdown.open .nav-dropdown-menu {
            display: block;
        }

        .nav-dropdown-divider {
            height: 1px;
            background: var(--card-border);
            margin: 8px 4px;
        }

        .nav-dropdown-header {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 6px 12px 4px;
        }

        .nav-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            background: none;
            border: none;
            color: var(--text-muted);
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            text-align: left;
        }

        .nav-dropdown-item:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-color);
        }

        .nav-dropdown-item.active {
            background: var(--primary-grad);
            color: #ffffff;
        }

        .nav-dropdown-item .item-icon {
            font-size: 15px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Grid layouts */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 30px;
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .panel-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Forms styling */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input, select, textarea {
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--card-border);
            padding: 12px 16px;
            border-radius: 12px;
            color: var(--text-color);
            font-family: inherit;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #a855f7;
            background: rgba(255, 255, 255, 0.07);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
        }

        .checkbox-container input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary-grad);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(168, 85, 247, 0.5);
        }

        /* Tables & Lists */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 12px 16px;
            font-size: 13px;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--card-border);
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--card-border);
            font-size: 14px;
        }

        .img-preview-mini {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.05);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            color: var(--accent-red);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            background: var(--accent-red);
            color: white;
        }

        /* Tables grid layout */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .table-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            position: relative;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .table-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }

        .table-num {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .table-status {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .status-available {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-green);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .status-occupied {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-orange);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .status-billing {
            background: rgba(99, 102, 241, 0.1);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.2);
        }

        .btn-qr {
            display: block;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-qr:hover {
            background: var(--primary-grad);
            border-color: transparent;
            color: white;
        }

        /* QR Code Modal preview */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(11, 15, 25, 0.85);
            backdrop-filter: blur(8px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #111827;
            border: 1px solid var(--card-border);
            padding: 30px;
            border-radius: 24px;
            text-align: center;
            max-width: 320px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            animation: slideUp 0.3s ease;
        }

        .modal-close {
            margin-top: 20px;
            display: inline-block;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            padding: 8px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        /* SweetAlert2 Styling overrides */
        .swal2-popup {
            font-family: 'Outfit', sans-serif !important;
            border-radius: 24px !important;
            background: #111827 !important;
            color: #f3f4f6 !important;
            border: 1px solid var(--card-border) !important;
        }
        body.light-theme .swal2-popup {
            background: #ffffff !important;
            color: #1f2937 !important;
            border-color: rgba(0,0,0,0.08) !important;
        }
        .swal2-title {
            color: inherit !important;
            font-family: 'Outfit', sans-serif !important;
        }
        .swal2-html-container {
            color: var(--text-muted) !important;
            font-family: 'Outfit', sans-serif !important;
        }
        .swal2-input {
            font-family: 'Outfit', sans-serif !important;
            border: 1px solid var(--card-border) !important;
            background: rgba(255, 255, 255, 0.05) !important;
            color: var(--text-color) !important;
            border-radius: 12px !important;
            font-size: 14px !important;
            padding: 10px 14px !important;
            box-shadow: none !important;
            margin-top: 10px !important;
        }
        body.light-theme .swal2-input {
            background: rgba(0, 0, 0, 0.03) !important;
            color: #1f2937 !important;
            border-color: rgba(0, 0, 0, 0.08) !important;
        }
        .swal2-confirm {
            background: var(--primary-grad) !important;
            border-radius: 12px !important;
            font-family: 'Outfit', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14px !important;
        }
        .swal2-cancel {
            border-radius: 12px !important;
            font-family: 'Outfit', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14px !important;
        }
        .swal2-validation-message {
            background: rgba(239, 68, 68, 0.1) !important;
            color: var(--accent-red) !important;
            border-radius: 10px !important;
            font-family: 'Outfit', sans-serif !important;
        }
    </style>
</head>
<body>
    <script>
        // Apply theme immediately on load to prevent flash of theme mismatch
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.add('light-theme');
        }

        <?php
            $shopShiftCfg = getShopShiftConfig($settings);
            $shopShiftWin = getShopShiftWindow('today', $settings);
        ?>
        window.SHOP_SHIFT = <?= json_encode($shopShiftCfg) ?>;
        window.getShopShiftWindow = function(preset) {
            const cfg = window.SHOP_SHIFT || { start_time: '15:00', end_time: '04:00', is_overnight: true };
            const startStr = cfg.start_time || '15:00';
            const endStr = cfg.end_time || '04:00';
            const [sh, sm] = startStr.split(':').map(n => parseInt(n, 10) || 0);
            const [eh, em] = endStr.split(':').map(n => parseInt(n, 10) || 0);
            const startMin = sh * 60 + sm;
            const endMin = eh * 60 + em;
            const isOvernight = endMin <= startMin;
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const fmt = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
            const nowMin = now.getHours() * 60 + now.getMinutes();

            const startD = new Date(now);
            const endD = new Date(now);
            if (isOvernight) {
                if (nowMin < startMin) {
                    startD.setDate(startD.getDate() - 1);
                } else {
                    endD.setDate(endD.getDate() + 1);
                }
                if (preset === 'yesterday_shift') {
                    startD.setDate(startD.getDate() - 1);
                    endD.setDate(endD.getDate() - 1);
                }
            } else if (preset === 'yesterday_shift') {
                startD.setDate(startD.getDate() - 1);
                endD.setDate(endD.getDate() - 1);
            }
            return {
                startDate: fmt(startD),
                endDate: fmt(endD),
                startTime: startStr,
                endTime: endStr
            };
        };

        function toggleTheme() {
            if (document.body.classList.contains('light-theme')) {
                document.body.classList.remove('light-theme');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.add('light-theme');
                localStorage.setItem('theme', 'light');
            }
        }
        
        function toggleSectionDropdown() {
            document.getElementById('section-dropdown').classList.toggle('open');
        }

        function selectSection(id, icon, label) {
            // Switch content pane
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            const targetPane = document.getElementById(id);
            if (targetPane) targetPane.classList.add('active');
            // Save state
            localStorage.setItem('admin_active_tab', id);
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', '#' + id);
            }
            // Update dropdown items
            document.querySelectorAll('.nav-dropdown-item').forEach(el => el.classList.remove('active'));
            const targetItem = document.getElementById('item-' + id);
            if (targetItem) targetItem.classList.add('active');
            // Update trigger label
            const dIcon = document.getElementById('dropdown-icon');
            if (dIcon && icon) dIcon.textContent = icon;
            const dLabel = document.getElementById('dropdown-label');
            if (dLabel && label) dLabel.textContent = label;
            // Close dropdown
            const sDropdown = document.getElementById('section-dropdown');
            if (sDropdown) sDropdown.classList.remove('open');
            // Fire data-fetch hooks (same as old switchTab)
            if (id === 'closures' && typeof fetchClosures === 'function') fetchClosures();
            else if (id === 'customers' && typeof fetchAdminCustomers === 'function') fetchAdminCustomers();
            else if (id === 'tax_reports' && typeof loadTaxReport === 'function') loadTaxReport();
            else if (id === 'analytics' && typeof loadAnalyticsReport === 'function') loadAnalyticsReport();
            else if (id === 'item_insights' && typeof loadItemInsights === 'function') loadItemInsights();
            else if (id === 'transactions' && typeof loadTransactionsReport === 'function') loadTransactionsReport();
            else if (id === 'total_collection' && typeof loadTotalCollectionReport === 'function') loadTotalCollectionReport();
            else if (id === 'petty_cash' && typeof loadInlinePettyCash === 'function') loadInlinePettyCash();
            else if (id === 'waiter_report' && typeof loadWaiterPerformanceReport === 'function') loadWaiterPerformanceReport();
            else if (id === 'inventory' && typeof loadInventory === 'function') loadInventory();
            else if (id === 'suppliers' && typeof loadSuppliers === 'function') loadSuppliers();
            else if (id === 'packs' && typeof loadPacksAdmin === 'function') loadPacksAdmin();
            else if (id === 'kpi' && typeof loadKPIs === 'function') loadKPIs();
        }

        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            const dd = document.getElementById('section-dropdown');
            if (dd && !dd.contains(e.target)) {
                dd.classList.remove('open');
            }
        });

        // Tab map for restore
        const TAB_MAP = {
            catalog:       { icon: '📋', label: 'Menu Catalog' },
            packs:         { icon: '🍱', label: 'Meal Packs & Combos' },
            settings:      { icon: '⚙️', label: 'Settings & Taxes' },
            tables:        { icon: '🪑', label: 'Tables & QR Codes' },
            users:         { icon: '👥', label: 'Users Management' },
            closures:      { icon: '🔄', label: 'Counter Shifts' },
            customers:     { icon: '🎁', label: 'Customers (Loyalty)' },
            inventory:     { icon: '📦', label: 'Inventory Stock' },
            suppliers:     { icon: '🚚', label: 'Suppliers Mgmt' },
            platforms:     { icon: '🌐', label: 'Online Platforms' },
            petty_cash:    { icon: '💵', label: 'Petty Cash Book' },
            total_collection: { icon: '💰', label: 'Total Collection Report' },
            transactions:  { icon: '🗂️', label: 'All Transactions' },
            tax_reports:   { icon: '🧾', label: 'VAT/Tax Reports' },
            analytics:     { icon: '📊', label: 'Sales & Product Analytics' },
            item_insights: { icon: '💡', label: 'Item Insights' },
            waiter_report: { icon: '🤵', label: 'Waiter Performance' },
            kpi:           { icon: '📈', label: 'Profit & KPI' }
        };

        // Restore active tab after DOM & section scripts are loaded
        document.addEventListener('DOMContentLoaded', function() {
            const hashTab = (window.location.hash || '').replace('#', '').trim();
            const saved = (hashTab && TAB_MAP[hashTab]) ? hashTab : (localStorage.getItem('admin_active_tab') || 'catalog');
            const validTab = TAB_MAP[saved] ? saved : 'catalog';
            const meta = TAB_MAP[validTab];
            selectSection(validTab, meta.icon, meta.label);
        });
    </script>
    <header>
        <div style="display: flex; align-items: center; gap: 16px;">
            <div class="header-logo">
                <?php if (!empty($settings['logo_path'])): ?>
                    <img src="/<?= ltrim(htmlspecialchars($settings['logo_path']), '/') ?>" alt="Logo" style="height: 32px; object-fit: contain; border-radius: 4px;">
                <?php endif; ?>
                <span class="header-title"><?= htmlspecialchars($settings['restaurant_name']) ?></span>
            </div>

            <!-- Section Dropdown -->
            <div class="nav-dropdown" id="section-dropdown">
                <button class="nav-dropdown-trigger" onclick="toggleSectionDropdown()" id="dropdown-trigger">
                    <span class="trigger-icon" id="dropdown-icon">📋</span>
                    <span class="trigger-label" id="dropdown-label">Menu Catalog</span>
                    <span class="chevron">▼</span>
                </button>
                <div class="nav-dropdown-menu" id="section-dropdown-menu">
                    <!-- Core & Operations -->
                    <button class="nav-dropdown-item active" id="item-catalog" onclick="selectSection('catalog','📋','Menu Catalog')">
                        <span class="item-icon">📋</span> Menu Catalog
                    </button>
                    <button class="nav-dropdown-item" id="item-packs" onclick="selectSection('packs','🍱','Meal Packs &amp; Combos')">
                        <span class="item-icon">🍱</span> Meal Packs &amp; Combos
                    </button>
                    <button class="nav-dropdown-item" id="item-settings" onclick="selectSection('settings','⚙️','Settings &amp; Taxes')">
                        <span class="item-icon">⚙️</span> Settings &amp; Taxes
                    </button>
                    <button class="nav-dropdown-item" id="item-tables" onclick="selectSection('tables','🪑','Tables &amp; QR Codes')">
                        <span class="item-icon">🪑</span> Tables &amp; QR Codes
                    </button>
                    <button class="nav-dropdown-item" id="item-users" onclick="selectSection('users','👥','Users Management')">
                        <span class="item-icon">👥</span> Users Management
                    </button>
                    <button class="nav-dropdown-item" id="item-closures" onclick="selectSection('closures','🔄','Counter Shifts')">
                        <span class="item-icon">🔄</span> Counter Shifts
                    </button>
                    <button class="nav-dropdown-item" id="item-customers" onclick="selectSection('customers','🎁','Customers (Loyalty)')">
                        <span class="item-icon">🎁</span> Customers (Loyalty)
                    </button>
                    <button class="nav-dropdown-item" id="item-inventory" onclick="selectSection('inventory','📦','Inventory Stock')">
                        <span class="item-icon">📦</span> Inventory Stock
                    </button>
                    <button class="nav-dropdown-item" id="item-suppliers" onclick="selectSection('suppliers','🚚','Suppliers Mgmt')">
                        <span class="item-icon">🚚</span> Suppliers Mgmt
                    </button>
                    <button class="nav-dropdown-item" id="item-platforms" onclick="selectSection('platforms','🌐','Online Platforms')">
                        <span class="item-icon">🌐</span> Online Platforms
                    </button>
                    <button class="nav-dropdown-item" id="item-petty_cash" onclick="selectSection('petty_cash','💵','Petty Cash Book')">
                        <span class="item-icon">💵</span> Petty Cash Book
                    </button>

                    <!-- Divider & Reports Header -->
                    <div class="nav-dropdown-divider"></div>
                    <div class="nav-dropdown-header">Reports &amp; Analytics</div>

                    <!-- Reports Group -->
                    <button class="nav-dropdown-item" id="item-total_collection" onclick="selectSection('total_collection','💰','Total Collection Report')">
                        <span class="item-icon">💰</span> Total Collection Report
                    </button>
                    <button class="nav-dropdown-item" id="item-transactions" onclick="selectSection('transactions','🗂️','All Transactions')">
                        <span class="item-icon">🗂️</span> All Transactions
                    </button>
                    <button class="nav-dropdown-item" id="item-tax_reports" onclick="selectSection('tax_reports','🧾','VAT/Tax Reports')">
                        <span class="item-icon">🧾</span> VAT/Tax Reports
                    </button>
                    <button class="nav-dropdown-item" id="item-analytics" onclick="selectSection('analytics','📊','Sales &amp; Product Analytics')">
                        <span class="item-icon">📊</span> Sales &amp; Product Analytics
                    </button>
                    <button class="nav-dropdown-item" id="item-item_insights" onclick="selectSection('item_insights','💡','Item Insights')">
                        <span class="item-icon">💡</span> Item Insights
                    </button>
                    <button class="nav-dropdown-item" id="item-waiter_report" onclick="selectSection('waiter_report','🤵','Waiter Performance')">
                        <span class="item-icon">🤵</span> Waiter Performance
                    </button>
                    <button class="nav-dropdown-item" id="item-kpi" onclick="selectSection('kpi','📈','Profit &amp; KPI')">
                        <span class="item-icon">📈</span> Profit &amp; KPI
                    </button>
                </div>
            </div>
        </div>

        <div class="header-nav">
            <button type="button" onclick="selectSection('petty_cash','💵','Petty Cash Book')" class="nav-link" style="background: rgba(16,185,129,0.14); color: #10b981 !important; border: 1px solid rgba(16,185,129,0.35); padding: 6px 12px; border-radius: 8px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; cursor: pointer;">💵 Petty Cash</button>
            <a href="/admin-app" class="nav-link" style="background: var(--primary-grad); color: white !important; padding: 6px 14px; border-radius: 8px; font-weight: 800; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; margin-right: 5px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);">👑 Admin App</a>
            <a href="kot" class="nav-link">KOT Monitor</a>
            <a href="counter" class="nav-link">Billing Counter</a>
            <a href="javascript:void(0)" onclick="showWaiterLoginQr()" class="nav-link" style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); color: #818cf8; padding: 6px 12px; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; margin-right: 5px;">📱 Waiter QR</a>
            <a href="javascript:void(0)" onclick="showTakeawayQr()" class="nav-link" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2); color: #f59e0b; padding: 6px 12px; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; margin-right: 5px;">🛍️ Take Away QR</a>
            <button type="button" onclick="changeOwnPasswordPrompt()" title="Change Password" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); cursor: pointer; font-size: 15px; width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle; margin-right: 6px; transition: all 0.3s;">🔑</button>
            <button type="button" onclick="toggleTheme()" title="Toggle Dark/Light Theme" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); cursor: pointer; font-size: 15px; width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle; margin-right: 6px; transition: all 0.3s;">🌓</button>
            <a href="logout" class="btn-logout" title="Logout" style="width: 34px; height: 34px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 15px;">🚪</a>
        </div>
    </header>

    <?php
    $expiryDate = $settings['software_expiry_date'] ?? null;
    if ($expiryDate && ($_SESSION['username'] ?? '') !== 'superadmin') {
        $today = new DateTime();
        $expire = new DateTime($expiryDate);
        $diff = $today->diff($expire);
        $daysLeft = (int)$diff->format('%R%a'); 
        
        if ($daysLeft >= 0 && $daysLeft <= 45) {
            echo '<div style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2); border-left: 4px solid var(--warning); padding: 15px 20px; margin: 20px auto 0; max-width: 1400px; width: 95%; border-radius: 8px; color: #d97706; font-weight: 600; font-size: 14px; display: flex; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">';
            echo '<div>⚠️ <span style="margin-left: 8px;">Software License Alert: Your license will expire in <strong style="font-size: 16px; text-decoration: underline;">' . $daysLeft . ' days</strong> (on ' . date('d M Y', strtotime($expiryDate)) . '). Please contact support to renew before the system locks.</span></div>';
            echo '</div>';
        }
    }
    ?>

    <div class="container">

        <!-- Catalog Tab -->
        <div id="catalog" class="tab-content active">
            <div class="grid-2">
                <!-- Categories Card -->
                <div class="panel-card">
                    <h2 class="panel-title" id="cat-form-title">Add Category</h2>
                    <form id="category-form" action="admin/categories" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="cat-id">
                        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Category Name</label>
                                <input class="form-input" type="text" name="name" id="cat-name-input" placeholder="e.g. Starter" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Display Order</label>
                                <input class="form-input" type="number" name="sort_order" id="cat-sort-input" placeholder="e.g. 1" min="1">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category Banner</label>
                            <input type="file" id="cat-image-input" name="image" accept="image/*">
                            <input type="hidden" name="cropped_image_category" id="cat-cropped-image-data">
                            <div id="cat-cropped-preview-container" style="display: none; align-items: center; gap: 10px; margin-top: 10px;">
                                <img id="cat-cropped-preview-img" src="" style="width: 100px; height: 50px; border-radius: 8px; object-fit: cover; border: 1px solid var(--card-border);">
                                <span style="font-size: 12px; color: var(--accent-green); font-weight: 600;">✓ Banner Cropped</span>
                            </div>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <button type="submit" class="btn-primary" id="cat-submit-btn">Add Category</button>
                            <button type="button" class="btn-delete" style="display:none; background: rgba(255,255,255,0.05); color: var(--text-color);" id="btn-cancel-cat-edit" onclick="resetCategoryForm()">Cancel Edit</button>
                        </div>
                    </form>

                    <h2 class="panel-title" style="margin-top: 30px;">Categories List</h2>
                    <table id="categories-table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Order</th>
                                <th style="width: 15%;">Banner</th>
                                <th style="width: 45%;">Name</th>
                                <th style="width: 25%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; font-weight: 700; font-size: 11px; padding: 2px 7px; border-radius: 6px; border: 1px solid rgba(99, 102, 241, 0.25);">#<?= (int)($cat['sort_order'] ?? 1) ?></span>
                                            <div style="display: inline-flex; flex-direction: column; gap: 2px;">
                                                <button type="button" onclick="reorderCategory(<?= $cat['id'] ?>, 'up')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Up">▲</button>
                                                <button type="button" onclick="reorderCategory(<?= $cat['id'] ?>, 'down')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Down">▼</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($cat['image_url']): ?>
                                            <img src="<?= htmlspecialchars($cat['image_url']) ?>" class="img-preview-mini">
                                        <?php else: ?>
                                            <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--text-muted);">None</div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-weight: 600; cursor: pointer; color: #818cf8; text-decoration: underline;" onclick="filterProductsByCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['name'], ENT_QUOTES) ?>')">
                                        <?= htmlspecialchars($cat['name']) ?> 📁
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <button type="button" class="btn-primary" style="padding: 6px 10px; font-size: 12px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); color: #818cf8; box-shadow: none; display: inline-flex; align-items: center; justify-content: center;" onclick='editCategory(<?= json_encode($cat) ?>)' title="Edit Category">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>
                                            <form action="admin/categories/delete/<?= $cat['id'] ?>" method="POST" style="display:inline;" class="confirm-delete" data-message="Delete category? All associated products will be deleted.">
                                                <button type="submit" class="btn-delete" style="padding: 6px 10px; font-size: 12px; display: inline-flex; align-items: center; justify-content: center;" title="Delete Category">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Products Card -->
                <div class="panel-card">
                    <h2 class="panel-title" id="product-form-title">Add/Edit Product</h2>
                    <form id="product-form" action="admin/products" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="prod-id">
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select name="category_id" id="prod-category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Product Name</label>
                                <input class="form-input" type="text" name="name" id="prod-name" placeholder="e.g. Garlic Bread" required>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Price (<?= htmlspecialchars($settings['currency_code']) ?>)</label>
                                <input class="form-input" type="number" step="0.001" name="price" id="prod-price" placeholder="0.000" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Sort Priority</label>
                                <input class="form-input" type="number" name="sort_order" id="prod-sort" placeholder="1 = First" min="1">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Product Image</label>
                                <input type="file" id="prod-image-input" name="image" accept="image/*">
                                <input type="hidden" name="cropped_image" id="cropped-image-data">
                                <div id="cropped-preview-container" style="display: none; align-items: center; gap: 10px; margin-top: 10px;">
                                    <img id="cropped-preview-img" src="" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; border: 1px solid var(--card-border);">
                                    <span style="font-size: 12px; color: var(--accent-green); font-weight: 600;">✓ Image Cropped</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="prod-desc" rows="2" placeholder="Item description..."></textarea>
                        </div>

                        <div style="display: flex; gap: 20px;">
                            <div class="form-group">
                                <label class="checkbox-container">
                                    <input type="checkbox" name="is_available" id="prod-available" value="1" checked>
                                    Available in Menu
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="checkbox-container">
                                    <input type="checkbox" name="is_counter_item" id="prod-counter-item" value="1">
                                    Counter Item
                                </label>
                            </div>
                        </div>

                        <div style="display:flex; gap:10px;">
                            <button type="submit" class="btn-primary">Save Product</button>
                            <button type="button" class="btn-delete" style="display:none; background: rgba(255,255,255,0.05); color: var(--text-color);" id="btn-cancel-edit" onclick="resetProductForm()">Cancel Edit</button>
                        </div>
                    </form>

                    <h2 class="panel-title" style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center;">
                        <span>Products List <span id="current-filter-label" style="font-size:12px; font-weight:600; color:var(--text-muted); background:rgba(255,255,255,0.05); padding:3px 8px; border-radius:6px; margin-left:10px;">Showing All</span></span>
                        <button type="button" onclick="filterProductsByCategory('all', 'Showing All')" class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); color: #818cf8; box-shadow: none;">Show All</button>
                    </h2>
                    <table id="products-table">
                        <thead>
                            <tr>
                                <th style="width: 12%;">Order</th>
                                <th style="width: 8%;">Img</th>
                                <th style="width: 30%;">Name</th>
                                <th style="width: 18%;">Category</th>
                                <th style="width: 16%;">Price</th>
                                <th style="width: 16%;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $prod): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 6px;">
                                            <span style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 700; font-size: 11px; padding: 2px 7px; border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.25);">#<?= (int)($prod['sort_order'] ?? 1) ?></span>
                                            <div style="display: inline-flex; flex-direction: column; gap: 2px;">
                                                <button type="button" onclick="reorderProduct(<?= $prod['id'] ?>, 'up')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Up">▲</button>
                                                <button type="button" onclick="reorderProduct(<?= $prod['id'] ?>, 'down')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Down">▼</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($prod['image_url']): ?>
                                            <img src="<?= htmlspecialchars($prod['image_url']) ?>" class="img-preview-mini">
                                        <?php else: ?>
                                            <div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--text-muted);">None</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; display: flex; align-items: center; gap: 8px;">
                                            <?= htmlspecialchars($prod['name']) ?>
                                            <?php if ((int)$prod['is_counter_item'] === 1): ?>
                                                <span class="table-status" style="background: rgba(168, 85, 247, 0.1); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.2); font-size: 10px; padding: 1px 6px;">Counter Item</span>
                                            <?php endif; ?>
                                        </div>
                                        <small style="color: var(--text-muted); font-size: 11px;"><?= htmlspecialchars(substr($prod['description'] ?? '', 0, 50)) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($prod['category_name']) ?></td>
                                    <td style="font-family: monospace; font-weight: 600;"><?= format_price($prod['price']) ?> <?= htmlspecialchars($settings['currency_code']) ?></td>
                                    <td>
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <button class="btn-primary" style="padding: 6px 10px; font-size: 12px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); color: #818cf8; box-shadow: none; display: inline-flex; align-items: center; justify-content: center;" 
                                                    onclick='editProduct(<?= json_encode($prod) ?>)' title="Edit Product">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                            </button>
                                            <button class="btn-primary" style="padding: 6px 10px; font-size: 12px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #10b981; box-shadow: none; display: inline-flex; align-items: center; justify-content: center;" 
                                                    onclick='manageRecipe(<?= json_encode($prod) ?>)' title="Manage Recipe">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                                </svg>
                                            </button>
                                            <form action="admin/products/delete/<?= $prod['id'] ?>" method="POST" style="display:inline;" class="confirm-delete" data-message="Delete this product?">
                                                <button type="submit" class="btn-delete" style="padding: 6px 10px; display: inline-flex; align-items: center; justify-content: center;" title="Delete Product">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Meal Packs & Combos Tab -->
        <div id="packs" class="tab-content">
            <div class="panel-card" style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 18px;">
                    <div>
                        <h2 class="panel-title" style="margin: 0; display: flex; align-items: center; gap: 8px;">
                            <span>🍱</span> Meal Packs &amp; Combos
                        </h2>
                        <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">
                            Create fixed-price bundles with category choices (e.g. 1 Burger, 1 Fries, 1 Drink). Customers can build their own custom pack when scanning Take Away or Dine-In QR menus.
                        </p>
                    </div>
                    <div>
                        <button type="button" class="btn-primary" onclick="openCreatePackModal()" style="padding: 10px 18px; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px;">
                            <span>➕</span> Create New Pack
                        </button>
                    </div>
                </div>

                <div style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; font-size: 13px; line-height: 1.5; color: var(--text-color); display: flex; align-items: flex-start; gap: 12px;">
                    <span style="font-size: 20px; flex-shrink: 0;">💡</span>
                    <div>
                        <strong>How Meal Packs Work:</strong> Assign any category (e.g. <em>Burgers</em>, <em>Fries</em>, <em>Drinks</em>) to a pack and specify the quantity (Nos) the customer can pick. 
                        When customers view the Take Away QR menu, tapping the pack opens an interactive selector allowing them to pick their preferred burger, fries, and drink, with the entire combo billed at the pack's fixed price.
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="data-table" id="admin-packs-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th style="width: 70px;">Image</th>
                                <th>Pack Name</th>
                                <th>Pack Price (<?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?>)</th>
                                <th>Category Slots &amp; Quantities</th>
                                <th>Status</th>
                                <th style="width: 140px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="admin-packs-table-body">
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                    Loading meal packs...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create / Edit Meal Pack Modal -->
        <div id="admin-pack-modal" class="modal" style="display: none; z-index: 1250;">
            <div class="modal-content" style="max-width: 680px; width: 95%; max-height: 90vh; display: flex; flex-direction: column; padding: 25px; text-align: left;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border); padding-bottom: 12px; margin-bottom: 18px;">
                    <div>
                        <h3 id="admin-pack-modal-title" style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-color);">
                            🍱 Add Meal Pack
                        </h3>
                        <p style="margin: 3px 0 0; font-size: 12px; color: var(--text-muted);">Configure pack name, fixed price, and category slots.</p>
                    </div>
                    <button type="button" onclick="closePackModal()" style="background: none; border: none; font-size: 24px; color: var(--text-muted); cursor: pointer; line-height: 1;">&times;</button>
                </div>

                <form id="admin-pack-form" onsubmit="savePackAdmin(event)" style="overflow-y: auto; padding-right: 5px; flex-grow: 1;">
                    <input type="hidden" id="pack-form-id" name="id" value="">
                    <input type="hidden" id="pack-form-slots-json" name="slots_json" value="">

                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600;">Pack Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" id="pack-form-name" name="name" class="form-input" placeholder="e.g. Burger Meal Pack, Dinner Pack" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600;">Pack Price (<?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?>) <span style="color: #ef4444;">*</span></label>
                            <input type="number" step="0.001" min="0" id="pack-form-price" name="price" class="form-input" placeholder="e.g. 2.500" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label class="form-label" style="font-weight: 600;">Description (Optional)</label>
                        <textarea id="pack-form-desc" name="description" class="form-input" rows="2" placeholder="e.g. Includes choice of any 1 Burger, 1 Fries, and 1 Soft Drink"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-weight: 600;">Pack Image (Optional)</label>
                            <input type="file" id="pack-form-image" name="image" accept="image/*" class="form-input">
                            <input type="hidden" id="pack-form-existing-image" name="existing_image_url" value="">
                            <div id="pack-form-image-preview" style="margin-top: 8px; display: none;">
                                <img src="" id="pack-form-image-img" style="height: 60px; border-radius: 8px; border: 1px solid var(--card-border); object-fit: cover;">
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: center;">
                            <label class="form-label" style="font-weight: 600;">Status</label>
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 4px;">
                                <input type="checkbox" id="pack-form-available" name="is_available" value="1" checked style="width: 18px; height: 18px; accent-color: #10b981;">
                                <span style="font-size: 13px; font-weight: 600; color: var(--text-color);">Active / Available for order</span>
                            </label>
                        </div>
                    </div>

                    <!-- Category Slots Builder -->
                    <div style="background: rgba(255, 255, 255, 0.02); border: 1.5px dashed var(--card-border); border-radius: 14px; padding: 18px; margin-bottom: 15px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                            <div>
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 6px;">
                                    <span>🧩</span> Pack Category Slots (What items can they choose?)
                                </h4>
                                <p style="margin: 2px 0 0; font-size: 12px; color: var(--text-muted);">
                                    Add categories to this pack and specify how many items the customer can pick from each category.
                                </p>
                            </div>
                            <button type="button" onclick="addPackSlotRow()" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                                <span>➕</span> Add Category Slot
                            </button>
                        </div>

                        <div id="pack-slots-container" style="display: flex; flex-direction: column; gap: 10px;">
                            <!-- Dynamic Slot Rows inserted here -->
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; border-top: 1px solid var(--card-border); padding-top: 15px; margin-top: 10px;">
                        <button type="button" class="modal-close" onclick="closePackModal()" style="margin: 0; padding: 10px 18px;">Cancel</button>
                        <button type="submit" id="btn-save-pack" class="btn-primary" style="padding: 10px 22px; font-weight: 700;">
                            Save Meal Pack
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Settings Tab -->
        <div id="settings" class="tab-content">
            <div class="panel-card" style="max-width: 800px; margin: 0 auto;">
                <h2 class="panel-title">Global settings & Tax configuration</h2>
                <form action="admin/settings" method="POST" enctype="multipart/form-data">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Restaurant Name</label>
                            <input class="form-input" type="text" name="restaurant_name" value="<?= htmlspecialchars($settings['restaurant_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Currency Code</label>
                            <select name="currency_code" required>
                                <option value="BHD" <?= $settings['currency_code'] === 'BHD' ? 'selected' : '' ?>>BHD - Bahraini Dinar</option>
                                <option value="SAR" <?= $settings['currency_code'] === 'SAR' ? 'selected' : '' ?>>SAR - Saudi Riyal</option>
                                <option value="AED" <?= $settings['currency_code'] === 'AED' ? 'selected' : '' ?>>AED - UAE Dirham</option>
                                <option value="OMR" <?= $settings['currency_code'] === 'OMR' ? 'selected' : '' ?>>OMR - Omani Rial</option>
                                <option value="QAR" <?= $settings['currency_code'] === 'QAR' ? 'selected' : '' ?>>QAR - Qatari Riyal</option>
                                <option value="KWD" <?= $settings['currency_code'] === 'KWD' ? 'selected' : '' ?>>KWD - Kuwaiti Dinar</option>
                                <option value="INR" <?= $settings['currency_code'] === 'INR' ? 'selected' : '' ?>>INR - Indian Rupee</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Time Zone</label>
                            <select name="time_zone" required>
                                <option value="Asia/Bahrain" <?= $settings['time_zone'] === 'Asia/Bahrain' ? 'selected' : '' ?>>Asia/Bahrain</option>
                                <option value="Asia/Riyadh" <?= $settings['time_zone'] === 'Asia/Riyadh' ? 'selected' : '' ?>>Asia/Riyadh</option>
                                <option value="Asia/Dubai" <?= $settings['time_zone'] === 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai</option>
                                <option value="Asia/Muscat" <?= $settings['time_zone'] === 'Asia/Muscat' ? 'selected' : '' ?>>Asia/Muscat</option>
                                <option value="Asia/Qatar" <?= $settings['time_zone'] === 'Asia/Qatar' ? 'selected' : '' ?>>Asia/Qatar</option>
                                <option value="Asia/Kuwait" <?= $settings['time_zone'] === 'Asia/Kuwait' ? 'selected' : '' ?>>Asia/Kuwait</option>
                                <option value="Asia/Kolkata" <?= $settings['time_zone'] === 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata</option>
                            </select>
                        </div>
                    </div>

                    <!-- Network ESC/POS Printer Configuration -->
                    <div style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 12px; padding: 20px; margin: 20px 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                            <h4 style="margin: 0; color: #818cf8; font-size: 15px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                                🖨️ ESC/POS Thermal Network Printer (EASY+ POS)
                            </h4>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" onclick="testNetworkPrinter('kot')" id="btn-test-kot-printer" class="btn" style="padding: 6px 14px; font-size: 12px; background: #f59e0b; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                                    ⚡ Test KOT Print
                                </button>
                                <button type="button" onclick="testNetworkPrinter('billing')" id="btn-test-billing-printer" class="btn" style="padding: 6px 14px; font-size: 12px; background: #6366f1; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">
                                    ⚡ Test Bill Print
                                </button>
                            </div>
                        </div>

                        <!-- Printing Mode & Paper Width Selection -->
                        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label class="form-label">Printing Mode</label>
                                <select name="printer_mode" id="printer_mode_select" onchange="togglePrinterModeFields()">
                                    <option value="network" <?= ($settings['printer_mode'] ?? 'network') === 'network' ? 'selected' : '' ?>>Direct Network ESC/POS (Silent Socket to IP)</option>
                                    <option value="browser" <?= ($settings['printer_mode'] ?? '') === 'browser' ? 'selected' : '' ?>>Browser Print Dialog (Popup)</option>
                                    <option value="both" <?= ($settings['printer_mode'] ?? '') === 'both' ? 'selected' : '' ?>>Both (Direct Socket + Browser Backup)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Paper Width</label>
                                <select name="printer_size" id="printer_size_input" required>
                                    <option value="80" <?= (int)($settings['printer_size'] ?? 80) === 80 ? 'selected' : '' ?>>80 MM Standard Width</option>
                                    <option value="58" <?= (int)($settings['printer_size'] ?? 80) === 58 ? 'selected' : '' ?>>58 MM Compact Width</option>
                                </select>
                                <small style="color: var(--text-muted); font-size: 11px;">Paper roll width</small>
                            </div>
                        </div>

                        <!-- Direct Network IP Configuration (Displayed when Direct Network / Both is active) -->
                        <div id="direct_network_ips_section" style="margin-top: 15px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <!-- KOT Printer IP -->
                                <div style="background: rgba(245, 158, 11, 0.06); border: 1px solid rgba(245, 158, 11, 0.25); border-radius: 10px; padding: 14px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                        <span style="font-weight: 700; font-size: 13px; color: #f59e0b; display: flex; align-items: center; gap: 6px;">
                                            🍳 KOT Printer IP Address
                                        </span>
                                        <span style="font-size: 11px; background: rgba(245, 158, 11, 0.15); color: #f59e0b; padding: 2px 8px; border-radius: 10px; font-weight: 600;">Kitchen</span>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 10px;">
                                        <div>
                                            <label class="form-label" style="font-size: 11px;">IP Address</label>
                                            <input class="form-input" type="text" name="kot_printer_ip" id="kot_printer_ip_input" value="<?= htmlspecialchars($settings['kot_printer_ip'] ?? '192.168.8.102') ?>" placeholder="e.g. 192.168.8.102" required>
                                        </div>
                                        <div>
                                            <label class="form-label" style="font-size: 11px;">Port</label>
                                            <input class="form-input" type="number" name="kot_printer_port" id="kot_printer_port_input" value="<?= htmlspecialchars($settings['kot_printer_port'] ?? $settings['printer_port'] ?? '9100') ?>" placeholder="9100" required>
                                        </div>
                                    </div>
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 6px;">
                                        Target IP for Kitchen Order Tickets
                                    </small>
                                </div>

                                <!-- Billing Printer IP -->
                                <div style="background: rgba(99, 102, 241, 0.06); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 10px; padding: 14px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                        <span style="font-weight: 700; font-size: 13px; color: #818cf8; display: flex; align-items: center; gap: 6px;">
                                            🧾 Billing Printer IP Address
                                        </span>
                                        <span style="font-size: 11px; background: rgba(99, 102, 241, 0.15); color: #818cf8; padding: 2px 8px; border-radius: 10px; font-weight: 600;">Cashier / Counter</span>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 10px;">
                                        <div>
                                            <label class="form-label" style="font-size: 11px;">IP Address</label>
                                            <input class="form-input" type="text" name="billing_printer_ip" id="billing_printer_ip_input" value="<?= htmlspecialchars($settings['billing_printer_ip'] ?? $settings['printer_ip'] ?? '192.168.8.101') ?>" placeholder="e.g. 192.168.8.101" required>
                                        </div>
                                        <div>
                                            <label class="form-label" style="font-size: 11px;">Port</label>
                                            <input class="form-input" type="number" name="billing_printer_port" id="billing_printer_port_input" value="<?= htmlspecialchars($settings['billing_printer_port'] ?? $settings['printer_port'] ?? '9100') ?>" placeholder="9100" required>
                                        </div>
                                    </div>
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 6px;">
                                        Target IP for Takeaway & Checkout receipts
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Browser Mode Helper Notice -->
                        <div id="browser_mode_notice" style="display: none; background: rgba(107, 114, 128, 0.08); border: 1px dashed var(--card-border); border-radius: 8px; padding: 12px; margin-top: 12px; font-size: 12px; color: var(--text-muted);">
                            ℹ️ <b>Browser Print Mode Selected:</b> Print requests will trigger the client device print dialog / RawBT. Direct network socket printing to IP will be bypassed.
                        </div>

                        <!-- Backward compatibility hidden fields -->
                        <input type="hidden" name="printer_ip" id="printer_ip_input" value="<?= htmlspecialchars($settings['printer_ip'] ?? '192.168.8.101') ?>">
                        <input type="hidden" name="printer_port" id="printer_port_input" value="<?= htmlspecialchars($settings['printer_port'] ?? '9100') ?>">

                        <!-- Auto-print Checkboxes -->
                        <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px; background: rgba(0,0,0,0.02); padding: 12px; border-radius: 8px; border: 1px solid var(--card-border);">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-main); cursor: pointer;">
                                <input type="checkbox" name="auto_print_kot" value="1" <?= !empty($settings['auto_print_kot']) ? 'checked' : '' ?>>
                                <span>⚡ Auto-print KOT on new order from Waiter Tab <span style="font-size: 11px; color: #f59e0b; font-weight: 600;">(Sends to KOT IP)</span></span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-main); cursor: pointer;">
                                <input type="checkbox" name="auto_print_bill" value="1" <?= !empty($settings['auto_print_bill']) ? 'checked' : '' ?>>
                                <span>🧾 Auto-print Bill on Takeaway & Checkout <span style="font-size: 11px; color: #818cf8; font-weight: 600;">(Sends to Billing IP)</span></span>
                            </label>
                        </div>

                        <!-- Left & Right Margin Controls -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 12px; background: rgba(0,0,0,0.02); padding: 12px; border-radius: 8px; border: 1px solid var(--card-border);">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">👈 Left Print Margin (mm)</label>
                                <input class="form-input" type="number" min="0" max="30" name="print_margin_left" value="<?= htmlspecialchars($settings['print_margin_left'] ?? '5') ?>" placeholder="5" required>
                                <small style="color: var(--text-muted); font-size: 11px;">Distance from left paper edge (Default: 5mm)</small>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">👉 Right Print Margin (mm)</label>
                                <input class="form-input" type="number" min="0" max="30" name="print_margin_right" value="<?= htmlspecialchars($settings['print_margin_right'] ?? '5') ?>" placeholder="5" required>
                                <small style="color: var(--text-muted); font-size: 11px;">Distance from right paper edge (Default: 5mm)</small>
                            </div>
                        </div>

                        <div id="printer-test-result" style="display: none; margin-top: 14px; padding: 10px 14px; border-radius: 8px; font-size: 12px;"></div>
                    </div>

                    <div style="background: rgba(99, 102, 241, 0.06); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: 12px; padding: 16px; margin-top: 15px;">
                        <div style="font-weight: 700; font-size: 14px; color: var(--text-color); margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                            <span>🕒</span> Shop Shift Timing
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Shift Start Time</label>
                                <input class="form-input" type="time" name="shift_start_time" value="<?= htmlspecialchars($shopShiftCfg['start_time']) ?>" required style="margin-bottom: 0;">
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">When the shop opens (e.g. 15:00 for 3:00 PM, 16:00 for 4:00 PM).</small>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Shift End Time</label>
                                <input class="form-input" type="time" name="shift_end_time" value="<?= htmlspecialchars($shopShiftCfg['end_time']) ?>" required style="margin-bottom: 0;">
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">Closing time (next day if earlier than start, e.g. 04:00 for 4:00 AM, 05:00 for 5:00 AM).</small>
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px;">
                        <div class="form-group">
                            <label class="form-label">Custom Inventory Units (Comma Separated)</label>
                            <input class="form-input" type="text" name="custom_units" id="settings-custom-units" value="<?= htmlspecialchars($settings['custom_units'] ?? 'Nos, Box, Packet, Gram, KG, Litre, ML') ?>" placeholder="e.g. Nos, Box, Packet, Gram, KG, Litre, ML" required>
                            <small style="color: var(--text-muted); display: block; margin-top: 5px;">These units appear in the Inventory Stock dropdown.</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Custom Inventory Categories (Comma Separated, Optional)</label>
                            <input class="form-input" type="text" name="custom_inventory_categories" id="settings-custom-inv-categories" value="<?= htmlspecialchars($settings['custom_inventory_categories'] ?? '') ?>" placeholder="e.g. Vegetables, Meat, Dairy, Packaging">
                            <small style="color: var(--text-muted); display: block; margin-top: 5px;">Optional categories for grouping Inventory Stock items.</small>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">Tax Configuration System</label>
                            <select name="tax_type" id="tax-type-select" onchange="toggleTaxFields()" required>
                                <option value="VAT" <?= $settings['tax_type'] === 'VAT' ? 'selected' : '' ?>>VAT (Single Tax)</option>
                                <option value="GST" <?= $settings['tax_type'] === 'GST' ? 'selected' : '' ?>>GST India (CGST + SGST)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Restaurant Logo</label>
                            <input type="file" name="logo" accept="image/*">
                            <?php if ($settings['logo_path']): ?>
                                <small style="display:block; margin-top:5px; color:var(--text-muted);">Current: <a href="<?= htmlspecialchars($settings['logo_path']) ?>" target="_blank" style="color:#818cf8; text-decoration:none;">View Logo</a></small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Tax Input Fields Dynamic -->
                    <div id="vat-fields" style="display: <?= $settings['tax_type'] === 'VAT' ? 'block' : 'none' ?>;">
                        <div class="form-group" style="max-width: 50%;">
                            <label class="form-label">VAT Percentage (%)</label>
                            <input class="form-input" type="number" step="0.01" name="vat_percent" value="<?= htmlspecialchars($settings['vat_percent']) ?>">
                        </div>
                    </div>

                    <div id="gst-fields" style="display: <?= $settings['tax_type'] === 'GST' ? 'block' : 'none' ?>; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label class="form-label">CGST Percentage (%)</label>
                            <input class="form-input" type="number" step="0.01" name="cgst_percent" value="<?= htmlspecialchars($settings['cgst_percent']) ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">SGST Percentage (%)</label>
                            <input class="form-input" type="number" step="0.01" name="sgst_percent" value="<?= htmlspecialchars($settings['sgst_percent']) ?>">
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--card-border); margin-top: 25px; padding-top: 20px;">
                        <h4 style="margin: 0 0 12px 0; color: #06b6d4; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">🚴 Delivery Driver Settings</h4>
                        <div class="form-group" style="max-width: 50%;">
                            <label class="form-label">Driver Commission Rate (%)</label>
                            <input class="form-input" type="number" step="0.01" min="0" max="100" name="delivery_commission_percent" value="<?= htmlspecialchars($settings['delivery_commission_percent'] ?? '5.00') ?>" required>
                            <small style="color: var(--text-muted); font-size: 11px;">Automatic commission credited to driver's wallet upon each completed delivery (e.g. 5%). Set to 0 to disable driver commissions and hide wallet.</small>
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--card-border); margin-top: 25px; padding-top: 20px;">
                        <h4 style="margin: 0 0 12px 0; color: #10b981; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">📱 BenefitPay QR Code</h4>
                        <p style="font-size: 12px; color: var(--text-muted); margin: 0 0 15px 0;">
                            Upload your restaurant's BenefitPay QR code. When delivery drivers deliver an order, this QR code will be displayed on their screen so customers can scan and pay directly via BenefitPay.
                        </p>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap;">
                            <?php if (!empty($settings['benefit_pay_qr'])): ?>
                                <div style="text-align: center; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); padding: 12px; border-radius: 12px;">
                                    <img src="/<?= ltrim($settings['benefit_pay_qr'], '/') ?>" alt="BenefitPay QR" style="max-width: 140px; max-height: 140px; object-fit: contain; border-radius: 8px; display: block; margin: 0 auto 8px auto;">
                                    <label style="font-size: 11.5px; color: #ef4444; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;">
                                        <input type="checkbox" name="remove_benefit_qr" value="1"> Remove QR Code
                                    </label>
                                </div>
                            <?php endif; ?>

                            <div class="form-group" style="flex: 1; min-width: 250px;">
                                <label class="form-label"><?= !empty($settings['benefit_pay_qr']) ? 'Change BenefitPay QR Image' : 'Upload BenefitPay QR Image' ?></label>
                                <input class="form-input" type="file" name="benefit_pay_qr" accept="image/*" style="padding: 8px;">
                                <small style="color: var(--text-muted); font-size: 11px;">Supported formats: PNG, JPG, JPEG, WebP. Recommended: Square high-resolution image.</small>
                            </div>
                        </div>
                    </div>

                    <?php if (($_SESSION['username'] ?? '') === 'superadmin'): ?>
                        <div style="border-top: 1px solid var(--card-border); margin-top: 25px; padding-top: 25px;">
                            <h4 style="margin: 0 0 15px 0; color: var(--accent-orange); font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">🔑 Software License Management (Superadmin Only)</h4>
                            <div class="form-group" style="max-width: 50%;">
                                <label class="form-label">Software Expiry Date</label>
                                <input class="form-input" type="date" name="software_expiry_date" value="<?= htmlspecialchars($settings['software_expiry_date'] ?? '2027-12-31') ?>" required style="padding: 10px 14px; border-radius: 12px; font-size: 14px; font-family: inherit;">
                            </div>
                        </div>

                        <!-- Superadmin Data Management Tools -->
                        <div style="border-top: 1px solid var(--card-border); margin-top: 25px; padding-top: 25px;">
                            <h4 style="margin: 0 0 12px 0; color: #6366f1; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">⚙️ Master Data & Client Handover Controls (Superadmin)</h4>
                            
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-top: 15px;">
                                <!-- Clear All Transactions Card -->
                                <div style="background: rgba(239, 68, 68, 0.06); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 16px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                            <span style="font-size: 20px;">🧹</span>
                                            <h5 style="margin: 0; color: #ef4444; font-size: 15px; font-weight: 700;">Clear All Transaction Data</h5>
                                        </div>
                                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0 0 14px 0; line-height: 1.5;">
                                            Wipes all orders, KOTs, bills, cash sessions, and stock logs. <br>
                                            <strong style="color: var(--text-color);">Preserves:</strong> Users, Menu Categories, Products, Tables & Settings.
                                        </p>
                                    </div>
                                    <button type="button" onclick="confirmClearTransactions()" class="btn-danger" style="background: #ef4444; color: white; padding: 10px 16px; border-radius: 10px; border: none; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);">
                                        🗑️ Wipe Transactions (Client Ready)
                                    </button>
                                </div>

                                <!-- Generate Master Demo Data Card -->
                                <div style="background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 16px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                            <span style="font-size: 20px;">🌱</span>
                                            <h5 style="margin: 0; color: #10b981; font-size: 15px; font-weight: 700;">Generate Master Demo Data</h5>
                                        </div>
                                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0 0 14px 0; line-height: 1.5;">
                                            Populate 25+ gourmet menu items, raw ingredients, recipes, and 7 days of realistic test orders, KOTs, and bills for client demonstration.
                                        </p>
                                    </div>
                                    <button type="button" onclick="confirmGenerateDemoData()" style="background: #10b981; color: white; padding: 10px 16px; border-radius: 10px; border: none; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                                        🌱 Seed Test / Demo Data
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div style="margin-top: 30px;">
                        <button type="submit" class="btn-primary" style="padding: 14px 30px;">Save settings</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tables & QR Tab -->
        <div id="tables" class="tab-content">
            <div class="grid-2">
                <!-- Add Table Card -->
                <div class="panel-card" style="align-self: start;">
                    <h2 class="panel-title">Add Dining Table</h2>
                    <form action="admin/tables" method="POST">
                        <div class="form-group">
                            <label class="form-label">Table Number</label>
                            <input class="form-input" type="number" name="table_number" placeholder="e.g. 21" min="1" required>
                        </div>
                        <button type="submit" class="btn-primary">Add Table</button>
                    </form>
                </div>

                <!-- Table Grid Card -->
                <div class="panel-card">
                    <h2 class="panel-title">Restaurant Table Grid (<?= count($tables) ?> Tables)</h2>
                    <div class="tables-grid">
                        <?php foreach ($tables as $tbl): ?>
                            <div class="table-card" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 150px;">
                                <?php if ($tbl['status'] === 'available'): ?>
                                    <form action="admin/tables/delete/<?= $tbl['table_number'] ?>" method="POST" style="position: absolute; top: 10px; right: 10px;" class="confirm-delete" data-message="Delete Table T<?= $tbl['table_number'] ?>?">
                                        <button type="submit" style="background:none; border:none; color:var(--accent-red); cursor:pointer; font-weight:bold; font-size:20px; line-height:1; padding:0;" title="Delete Table">×</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (!empty($tbl['waiter_name']) && ($tbl['status'] === 'occupied' || $tbl['status'] === 'billing')): ?>
                                    <div class="table-waiter-name" style="font-size: 11px; font-weight: bold; text-transform: uppercase; color: var(--accent-orange); margin-bottom: 5px; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        👤 <?= htmlspecialchars($tbl['waiter_name']) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="table-num" style="margin-bottom: 5px;">T<?= $tbl['table_number'] ?></div>
                                <div>
                                    <span class="table-status status-<?= $tbl['status'] ?>">
                                        <?= htmlspecialchars($tbl['status']) ?>
                                    </span>
                                </div>
                                <a href="#" class="btn-qr" onclick="showQrCode(<?= $tbl['table_number'] ?>); return false;">Get QR Code</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users Management Tab -->
        <div id="users" class="tab-content">
            <div class="grid-2">
                <!-- Add User Card -->
                <div class="panel-card" style="align-self: start;">
                    <h2 class="panel-title">Add New User</h2>
                    <form action="admin/users" method="POST">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input class="form-input" type="text" name="name" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <input class="form-input" type="text" name="username" placeholder="e.g. johndoe" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input class="form-input" type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select name="role" required>
                                <option value="waiter">Waiter</option>
                                <option value="kot">Kitchen Chef</option>
                                <option value="counter">Counter User</option>
                                <option value="delivery">Delivery Driver</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary">Add User</button>
                    </form>
                </div>

                <!-- Users List Card -->
                <div class="panel-card">
                    <h2 class="panel-title">Users Directory</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $usr): ?>
                                <?php if ($usr['username'] === 'superadmin') continue; ?>
                                <tr>
                                    <td style="font-weight: 600;"><?= htmlspecialchars($usr['name']) ?></td>
                                    <td><?= htmlspecialchars($usr['username']) ?></td>
                                    <td>
                                        <?php 
                                            switch($usr['role']) {
                                                case 'admin': echo '<span class="table-status" style="background:rgba(168,85,247,0.1); color:#c084fc; border:1px solid rgba(168,85,247,0.2);">Admin</span>'; break;
                                                case 'waiter': echo '<span class="table-status status-available">Waiter</span>'; break;
                                                case 'kot': echo '<span class="table-status status-occupied">Kitchen Chef</span>'; break;
                                                case 'counter': echo '<span class="table-status status-billing">Counter User</span>'; break;
                                                case 'delivery': echo '<span class="table-status" style="background:rgba(14,165,233,0.15); color:#38bdf8; border:1px solid rgba(14,165,233,0.3);">Delivery Driver</span>'; break;
                                                default: echo htmlspecialchars($usr['role']);
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ((int)$usr['is_active'] === 1): ?>
                                            <span class="table-status status-available">Active</span>
                                        <?php else: ?>
                                            <span class="table-status status-occupied" style="background:rgba(239,68,68,0.1); color:var(--accent-red); border:1px solid rgba(239,68,68,0.2);">Deactivated</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ((int)$usr['id'] !== 1 && (int)$usr['id'] !== 6): ?>
                                            <form action="admin/users/status/<?= $usr['id'] ?>" method="POST" style="display:inline; margin-right: 5px;">
                                                <input type="hidden" name="is_active" value="<?= (int)$usr['is_active'] === 1 ? 0 : 1 ?>">
                                                <button type="submit" class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: <?= (int)$usr['is_active'] === 1 ? 'rgba(245,158,11,0.1)' : 'rgba(16,185,129,0.1)' ?>; border: 1px solid <?= (int)$usr['is_active'] === 1 ? 'rgba(245,158,11,0.2)' : 'rgba(16,185,129,0.2)' ?>; color: <?= (int)$usr['is_active'] === 1 ? 'var(--accent-orange)' : 'var(--accent-green)' ?>; box-shadow: none;">
                                                    <?= (int)$usr['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                                                </button>
                                            </form>
                                            <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; box-shadow: none; margin-right: 5px;" onclick="resetUserPasswordPrompt(<?= $usr['id'] ?>, '<?= htmlspecialchars($usr['name'], ENT_QUOTES) ?>')">
                                                🔑 Reset Pass
                                            </button>
                                            <form action="admin/users/delete/<?= $usr['id'] ?>" method="POST" style="display:inline;" class="confirm-delete" data-message="Delete user <?= htmlspecialchars($usr['name']) ?>?">
                                                <button type="submit" class="btn-delete" style="padding: 6px 12px;">Delete</button>
                                            </form>
                                        <?php else: ?>
                                            <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2); color: #818cf8; box-shadow: none; margin-right: 5px;" onclick="resetUserPasswordPrompt(<?= $usr['id'] ?>, '<?= htmlspecialchars($usr['name'], ENT_QUOTES) ?>')">
                                                🔑 Reset Pass
                                            </button>
                                            <span style="color:var(--text-muted); font-size:12px; font-weight:600;">System Protected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Closures Tab -->
        <div id="closures" class="tab-content">
            <div class="panel-card" style="margin-bottom: 30px;">
                <h2 class="panel-title">Pending Shift Closures</h2>
                <div id="pending-closures-container">
                    <p style="color: var(--text-muted); padding: 20px 0; text-align: center;">Loading pending closures...</p>
                </div>
            </div>

            <div class="panel-card">
                <h2 class="panel-title">Recent Closed Shifts</h2>
                <div id="closed-shifts-history-container" style="overflow-x: auto;">
                    <p style="color: var(--text-muted); padding: 20px 0; text-align: center;">Loading shift history...</p>
                </div>
            </div>
        </div>

        <!-- Customers Tab -->
        <div id="customers" class="tab-content">
            <div class="panel-card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <h2 class="panel-title" style="margin: 0;">👥 Customer Loyalty Directory & Insights</h2>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" onclick="exportAdminCustomersExcel()" class="btn-checkout" style="padding: 9px 16px; font-size: 13px; background: #059669; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                            <span>📥</span> Export to Excel (.xlsx)
                        </button>
                        <button type="button" onclick="exportAdminCustomersVcard()" class="btn-checkout" style="padding: 9px 16px; font-size: 13px; background: #6366f1; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                            <span>📇</span> Export Business Cards (.vcf)
                        </button>
                    </div>
                </div>
                <div style="overflow-x: auto; margin-top: 15px;">
                    <table id="admin-customers-table">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Customer Name</th>
                                <th style="text-align: left;">Mobile Number</th>
                                <th style="text-align: left;">Gender</th>
                                <th style="text-align: right; width: 120px;">Total Visits</th>
                                <th style="text-align: right; width: 160px;">Total Amount Spent</th>
                                <th style="text-align: right; width: 160px;">Total Discount</th>
                                <th style="text-align: right; width: 160px;">Signup Date</th>
                                <th style="text-align: center; width: 140px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="admin-customers-table-body">
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">Loading customer directory...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- All Transactions Tab -->
        <div id="transactions" class="tab-content">
            <div class="panel-card">
                <h2 class="panel-title">🗂️ All Transactions (Billing, Online, Takeaway, Waiter, Self Orders)</h2>
                
                <div class="dt-header" style="margin-bottom: 20px; flex-wrap: wrap; gap: 15px; justify-content: space-between;">
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <div>
                            <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Start Date</label>
                            <input type="date" id="trans-start-date" class="form-input" style="width: auto; padding: 8px 12px;" value="<?= htmlspecialchars($shopShiftWin['start_date']) ?>">
                        </div>
                        <div>
                            <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">Start Time</label>
                            <input type="time" id="trans-start-time" class="form-input" style="width: 136px; min-width: 130px; padding: 8px 10px;" value="<?= htmlspecialchars($shopShiftCfg['start_time']) ?>">
                        </div>
                        <div>
                            <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">End Date</label>
                            <input type="date" id="trans-end-date" class="form-input" style="width: auto; padding: 8px 12px;" value="<?= htmlspecialchars($shopShiftWin['end_date']) ?>">
                        </div>
                        <div>
                            <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px;">End Time</label>
                            <input type="time" id="trans-end-time" class="form-input" style="width: 136px; min-width: 130px; padding: 8px 10px;" value="<?= htmlspecialchars($shopShiftCfg['end_time']) ?>">
                        </div>
                        <div style="align-self: flex-end; display: flex; gap: 8px;">
                            <button class="btn btn-primary" onclick="loadTransactionsReport()" style="padding: 9px 20px; height: 38px;">Filter</button>
                            <button type="button" class="btn" onclick="resetTransactionsToShift()" style="padding: 9px 14px; height: 38px; background: rgba(99,102,241,0.14); color: #818cf8; border: 1px solid rgba(99,102,241,0.35); border-radius: 8px; font-weight: 600; cursor: pointer;">🌙 Shift (<?= htmlspecialchars($shopShiftCfg['label']) ?>)</button>
                        </div>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                        <button type="button" onclick="exportTransactionsToExcel()" class="btn-checkout" style="padding: 9px 18px; font-size: 13px; background: #059669; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                            <span>📥</span> Export to Excel (.xlsx)
                        </button>
                        <button type="button" onclick="exportTransactionsToPDF()" class="btn-checkout" style="padding: 9px 18px; font-size: 13px; background: #dc2626; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(220,38,38,0.3);">
                            <span>📄</span> PDF Report
                        </button>
                    </div>
                </div>

                <div class="transactions-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--card-border);">
                    <button class="trans-tab-btn active" data-cat="all" onclick="filterTransactionsTab('all')">All</button>
                    <button class="trans-tab-btn" data-cat="self_order" onclick="filterTransactionsTab('self_order')">Self Orders</button>
                    <button class="trans-tab-btn" data-cat="waiter_order" onclick="filterTransactionsTab('waiter_order')">Waiter Orders</button>
                    <button class="trans-tab-btn" data-cat="takeaway" onclick="filterTransactionsTab('takeaway')">Takeaway</button>
                    <button class="trans-tab-btn" data-cat="online" onclick="filterTransactionsTab('online')">Online Orders</button>
                    <button class="trans-tab-btn" data-cat="cancelled" onclick="filterTransactionsTab('cancelled')" style="color: #ef4444;">🚫 Cancelled Orders <span id="trans-cancelled-badge" style="background: rgba(239,68,68,0.15); color: #ef4444; padding: 2px 7px; border-radius: 10px; font-size: 11px; margin-left: 4px; font-weight: 700;">0</span></button>
                </div>

                <div id="transactions-summary" style="margin-bottom: 20px; padding: 15px; background: rgba(99, 102, 241, 0.05); border-radius: 8px; display: flex; gap: 30px; align-items: center;">
                    <div>
                        <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Total Amount</div>
                        <div style="font-size: 20px; font-weight: 800; color: var(--accent-blue);"><span id="trans-total-amount">0.000</span> <small style="font-size: 0.6em; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code']) ?></small></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Transactions</div>
                        <div style="font-size: 20px; font-weight: 800; color: var(--text-primary);"><span id="trans-total-count">0</span></div>
                    </div>
                </div>

                <style>
                    .trans-tab-btn {
                        background: none; border: none; padding: 10px 15px; font-weight: 600; font-size: 14px;
                        color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.2s;
                    }
                    .trans-tab-btn:hover { color: var(--text-primary); }
                    .trans-tab-btn.active { color: var(--accent-blue); border-bottom-color: var(--accent-blue); }
                </style>

                <div class="table-responsive">
                    <table class="data-table" id="transactions-report-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date & Time</th>
                                <th>Type</th>
                                <th>Details</th>
                                <th>Status</th>
                                <th>Payment Method</th>
                                <th>Total Amount</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="transactions-report-table-body">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Petty Cash Book Tab -->
        <div id="petty_cash" class="tab-content">
            <div class="panel-card">
                <?php include __DIR__ . '/partials/petty_cash_panel.php'; ?>
            </div>
        </div>

        <!-- Admin Order Details Modal -->
        <div id="admin-order-details-modal" class="modal" style="display: none; z-index: 1200;">
            <div class="modal-content" style="max-width: 650px; width: 95%; text-align: left; max-height: 90vh; display: flex; flex-direction: column; padding: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border); padding-bottom: 12px; margin-bottom: 15px;">
                    <div>
                        <h3 id="admin-modal-order-title" style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-color);">📋 Order Details</h3>
                        <div id="admin-modal-order-badges" style="display: flex; gap: 8px; margin-top: 6px; flex-wrap: wrap;"></div>
                    </div>
                    <button onclick="closeOrderDetailsModal()" style="background: none; border: none; font-size: 24px; color: var(--text-muted); cursor: pointer; line-height: 1;">&times;</button>
                </div>

                <!-- Order Meta Info -->
                <div id="admin-modal-order-meta" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 12px 15px; margin-bottom: 15px; display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; font-size: 13px;">
                </div>

                <!-- Items Table Container -->
                <div style="flex: 1; overflow-y: auto; max-height: 240px; margin-bottom: 15px; border: 1px solid var(--card-border); border-radius: 10px;">
                    <table style="width: 100%; border-collapse: collapse; margin-top: 0;">
                        <thead>
                            <tr style="background: rgba(255,255,255,0.04); border-bottom: 1px solid var(--card-border);">
                                <th style="padding: 10px 12px; font-size: 11px; text-transform: uppercase;">Item</th>
                                <th style="padding: 10px 12px; font-size: 11px; text-transform: uppercase; text-align: right;">Price</th>
                                <th style="padding: 10px 12px; font-size: 11px; text-transform: uppercase; text-align: center;">Qty</th>
                                <th style="padding: 10px 12px; font-size: 11px; text-transform: uppercase; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody id="admin-modal-items-body">
                        </tbody>
                    </table>
                </div>

                <!-- Totals Breakdown -->
                <div id="admin-modal-totals-box" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 12px 15px; margin-bottom: 15px; font-size: 13px;">
                </div>

                <!-- Modal Actions -->
                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; border-top: 1px solid var(--card-border); padding-top: 15px;">
                    <div style="margin-right: auto; display: flex; gap: 8px;">
                        <?php if (in_array(($_SESSION['username'] ?? ''), ['superadmin', 'admin', 'counter']) || in_array(($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''), ['admin', 'counter', 'cashier'])): ?>
                            <button type="button" id="admin-modal-cancel-btn" onclick="cancelCurrentModalTransaction()" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); padding: 10px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <span>🚫</span> Cancel Order
                            </button>
                        <?php endif; ?>
                        <?php if (($_SESSION['username'] ?? '') === 'superadmin'): ?>
                            <button type="button" id="admin-modal-delete-btn" onclick="deleteCurrentModalTransaction()" style="background: #ef4444; color: white; padding: 10px 18px; border-radius: 8px; border: none; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);">
                                <span>🗑️</span> Delete Transaction
                            </button>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="modal-close" onclick="closeOrderDetailsModal()" style="margin-top: 0; padding: 10px 20px;">Close</button>
                    <button type="button" id="admin-modal-print-btn" class="btn-primary" style="padding: 10px 22px; display: inline-flex; align-items: center; gap: 8px; font-weight: 700;">
                        <span>🖨️</span> Print Receipt (Thermal)
                    </button>
                </div>
            </div>
        </div>

        <!-- Total Collection Report Tab -->
        <div id="total_collection" class="tab-content">
            <div class="panel-card" style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                    <div>
                        <h2 class="panel-title" style="margin-bottom: 4px;">💰 Total Collection Report</h2>
                        <div style="color: var(--text-muted); font-size: 13px;">Shift &amp; custom-time collection reconciliation (Cash, Card, QR Pay, Online Platforms) with parent-child transaction details.</div>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" onclick="exportAdminTotalCollectionExcel()" class="btn-checkout" style="padding: 9px 18px; font-size: 13px; background: #059669; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                            <span>📥</span> Export to Excel (.xlsx)
                        </button>
                        <button type="button" onclick="exportAdminTotalCollectionCsv()" class="btn-secondary" style="padding: 9px 14px; font-size: 13px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <span>📄</span> CSV
                        </button>
                        <button type="button" onclick="printAdminTotalCollection()" class="btn-secondary" style="padding: 9px 14px; font-size: 13px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <span>🖨️</span> Print Shift
                        </button>
                    </div>
                </div>

                <!-- Shift Presets Bar -->
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 18px; background: rgba(255,255,255,0.02); padding: 10px 14px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-right: 4px;">⚡ Quick Shifts:</span>
                    <button type="button" class="btn-shift-preset active" id="btn-preset-current" onclick="setAdminShiftPreset('current')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid rgba(99,102,241,0.3); background: rgba(99,102,241,0.15); color: #818cf8; cursor: pointer;">
                        🌙 Shift (<?= htmlspecialchars($shopShiftCfg['start_label'] . ' - ' . $shopShiftCfg['end_label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset" id="btn-preset-yesterday-shift" onclick="setAdminShiftPreset('yesterday_shift')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        🌙 Yesterday Shift (<?= htmlspecialchars($shopShiftCfg['label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset" id="btn-preset-today" onclick="setAdminShiftPreset('today')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        ☀️ Today Full Day (00:00 - 23:59)
                    </button>
                    <button type="button" class="btn-shift-preset" id="btn-preset-yesterday" onclick="setAdminShiftPreset('yesterday')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        📅 Yesterday Full Day
                    </button>
                </div>

                <!-- Custom Range Inputs Row -->
                <div style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 25px; background: rgba(255,255,255,0.01); padding: 14px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Date</label>
                        <input type="date" id="admin-tc-from-date" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 140px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Time</label>
                        <input type="time" id="admin-tc-from-time" class="form-input" value="<?= htmlspecialchars($shopShiftCfg['start_time']) ?>" style="padding: 8px 10px; font-size: 13px; width: 136px; min-width: 132px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Date</label>
                        <input type="date" id="admin-tc-to-date" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 145px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Time</label>
                        <input type="time" id="admin-tc-to-time" class="form-input" value="<?= htmlspecialchars($shopShiftCfg['end_time']) ?>" style="padding: 8px 10px; font-size: 13px; width: 136px; min-width: 132px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">Cashier / Staff</label>
                        <select id="admin-tc-cashier" class="form-input" style="padding: 8px 12px; font-size: 13px; width: 150px; margin-bottom: 0;">
                            <option value="all">All Cashiers</option>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="button" onclick="loadTotalCollectionReport()" class="btn-primary" style="padding: 9px 22px; font-size: 13px; margin-bottom: 0; font-weight: 700; box-shadow: none;">
                        🔍 Filter Report
                    </button>
                    <div id="admin-tc-period-badge" style="margin-left: auto; font-size: 12px; color: var(--text-muted); align-self: center; font-weight: 600;">
                        <!-- Filled by JS -->
                    </div>
                </div>

                <!-- KPI Cards Row -->
                <div class="grid-3" style="grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 15px; margin-bottom: 25px;">
                    <!-- Cash KPI -->
                    <div class="panel-card" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>💵</span> Cash Collection
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="admin-tc-cash-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="admin-tc-cash-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- Card KPI -->
                    <div class="panel-card" style="background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>💳</span> Card Payments
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="admin-tc-card-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="admin-tc-card-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- QR Pay KPI -->
                    <div class="panel-card" style="background: rgba(168, 85, 247, 0.05); border: 1px solid rgba(168, 85, 247, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #a855f7; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>📱</span> QR / BenefitPay
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="admin-tc-qr-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="admin-tc-qr-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- Online Platforms KPI -->
                    <div class="panel-card" style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>🌐</span> Online Platforms
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="admin-tc-online-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="admin-tc-online-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">Talabat, Jahez, etc.</div>
                    </div>

                    <!-- GRAND TOTAL KPI -->
                    <div class="panel-card" style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(16,185,129,0.15)); border: 1.5px solid rgba(16, 185, 129, 0.4); padding: 18px; border-radius: 14px; position: relative; overflow: hidden; box-shadow: 0 4px 15px rgba(16,185,129,0.1);">
                        <div style="font-size: 12px; font-weight: 800; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>👑</span> Grand Total Collection
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="admin-tc-grand-total" style="font-size: 28px; font-weight: 900; color: #10b981;">0.000</span>
                            <span style="font-size: 13px; color: #10b981; font-weight: 700;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="admin-tc-total-bills" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 600;">0 Total Paid Orders</div>
                    </div>
                </div>

                <!-- Categorized Parent-Child Tables Container -->
                <div id="admin-tc-categories-container" style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Loading collection report data...
                    </div>
                </div>
            </div>
        </div>

        <!-- VAT / Tax Reports Tab -->
        <div id="tax_reports" class="tab-content">
            <div class="panel-card">
                <h2 class="panel-title">📄 VAT / Tax Reports (Govt. Compliance)</h2>
                
                <!-- Filter Section -->
                <div class="dt-header" style="margin-bottom: 20px; flex-wrap: wrap; gap: 15px; justify-content: space-between;">
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">Start Date</label>
                            <input type="date" id="tax-start-date" class="form-input" style="padding: 8px 12px; font-size: 13px; width: 140px; margin-bottom: 0;" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">End Date</label>
                            <input type="date" id="tax-end-date" class="form-input" style="padding: 8px 12px; font-size: 13px; width: 140px; margin-bottom: 0;" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button onclick="loadTaxReport()" class="btn-primary" style="padding: 9px 20px; font-size: 13px; margin-top: 15px; box-shadow: none;">
                            Filter Report
                        </button>
                    </div>
                    <button onclick="exportTaxReportToExcel()" class="btn-checkout" style="padding: 9px 20px; font-size: 13px; margin-top: 15px; background: var(--accent-green); border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        📥 Export to Excel (CSV)
                    </button>
                </div>

                <!-- Report Table -->
                <div style="overflow-x: auto; margin-top: 15px;">
                    <table id="tax-report-table" style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Invoice ID</th>
                                <th style="text-align: left;">Date & Time</th>
                                <th style="text-align: right;">Subtotal</th>
                                <th style="text-align: right;">VAT/Tax Amt</th>
                                <th style="text-align: right;">Discount Amt</th>
                                <th style="text-align: right;">Grand Total</th>
                                <th style="text-align: left;">Payment Method</th>
                                <th style="text-align: left;">Cashier</th>
                            </tr>
                        </thead>
                        <tbody id="tax-report-table-body">
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">Please select a date range and click filter to generate report.</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr style="border-top: 2px solid var(--card-border); font-weight: 800; background: rgba(255,255,255,0.01);">
                                <td colspan="2" style="padding: 12px; text-align: left;">Total Summary</td>
                                <td id="tax-total-subtotal" style="padding: 12px; text-align: right; color: var(--text-color);">0.000</td>
                                <td id="tax-total-tax" style="padding: 12px; text-align: right; color: var(--accent-orange);">0.000</td>
                                <td id="tax-total-discount" style="padding: 12px; text-align: right; color: var(--accent-red);">0.000</td>
                                <td id="tax-total-grand" style="padding: 12px; text-align: right; color: var(--accent-green);">0.000</td>
                                <td colspan="2" style="padding: 12px;"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <!-- Item Insights Tab -->
        <div id="item_insights" class="tab-content">
            <div class="panel-card">
                <h2 class="panel-title">Item Insights & Consumption Report</h2>
                
                <div style="display: flex; gap: 15px; margin-bottom: 20px; align-items: flex-end; flex-wrap: wrap;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">From Date</label>
                        <input type="date" id="insights-from" class="form-input" style="width: auto;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">To Date</label>
                        <input type="date" id="insights-to" class="form-input" style="width: auto;">
                    </div>
                    <button class="btn-primary" onclick="loadItemInsights()">Filter</button>
                </div>

                <h3 style="margin-bottom: 15px;">Fast/Slow Moving & Profitability Table</h3>
                <table id="insights-table" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Qty Sold</th>
                            <th style="text-align: right;">Sales Revenue</th>
                            <th style="text-align: right;">Recipe/Consumption Cost</th>
                            <th style="text-align: right;">Net Profit</th>
                            <th style="text-align: center;">Margin %</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated via AJAX -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <th style="text-align:right">Total:</th>
                            <th id="insights-total-qty" style="text-align: center;">0</th>
                            <th id="insights-total-rev" style="text-align: right;">0</th>
                            <th id="insights-total-cost" style="text-align: right;">0</th>
                            <th id="insights-total-profit" style="text-align: right;">0</th>
                            <th id="insights-total-margin" style="text-align: center;">0%</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Sales & Product Analytics Tab -->
        <div id="analytics" class="tab-content">
            <div class="panel-card">
                <h2 class="panel-title">📈 Sales & Product Analytics</h2>
                
                <!-- Filter Section -->
                <div class="dt-header" style="margin-bottom: 25px; flex-wrap: wrap; gap: 15px; justify-content: space-between;">
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">Start Date</label>
                            <input type="date" id="analytics-start-date" class="form-input" style="padding: 8px 12px; font-size: 13px; width: 140px; margin-bottom: 0;" value="<?= date('Y-m-d', strtotime('-30 days')) ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">End Date</label>
                            <input type="date" id="analytics-end-date" class="form-input" style="padding: 8px 12px; font-size: 13px; width: 140px; margin-bottom: 0;" value="<?= date('Y-m-d') ?>">
                        </div>
                        <button onclick="loadAnalyticsReport()" class="btn-primary" style="padding: 9px 20px; font-size: 13px; margin-top: 15px; box-shadow: none;">
                            Filter Analytics
                        </button>
                    </div>
                    <button onclick="exportAnalyticsToExcel()" class="btn-checkout" style="padding: 9px 20px; font-size: 13px; margin-top: 15px; background: var(--accent-green); border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        📥 Export to Excel (CSV)
                    </button>
                </div>

                <!-- KPI Cards Row -->
                <div class="grid-3" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div class="panel-card" style="background: rgba(255, 255, 255, 0.01); border-color: var(--card-border); padding: 20px; text-align: center;">
                        <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Items Sold</div>
                        <div id="kpi-total-qty" style="font-size: 28px; font-weight: 800; color: var(--text-color);">0</div>
                    </div>
                    <div class="panel-card" style="background: rgba(255, 255, 255, 0.01); border-color: var(--card-border); padding: 20px; text-align: center;">
                        <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Total Sales Revenue</div>
                        <div id="kpi-total-revenue" style="font-size: 28px; font-weight: 800; color: var(--accent-green);">0.000 <?= htmlspecialchars($settings['currency_code']) ?></div>
                    </div>
                    <div class="panel-card" style="background: rgba(255, 255, 255, 0.01); border-color: var(--card-border); padding: 20px; text-align: center;">
                        <div style="font-size: 12px; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Top Performing Item</div>
                        <div id="kpi-top-product" style="font-size: 18px; font-weight: 800; color: var(--accent-orange); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-top: 5px;">None</div>
                    </div>
                </div>

                <!-- Side-by-Side Tables Grid -->
                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
                    <!-- Fast Moving Items Card -->
                    <div class="panel-card" style="background: rgba(255, 255, 255, 0.01); border-color: var(--card-border); padding: 20px;">
                        <h3 class="panel-title" style="font-size: 16px; margin-bottom: 15px;">🔥 Fast Moving Items (By Quantity)</h3>
                        <div style="overflow-x: auto;">
                            <table id="fast-moving-table" style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: left;">Product</th>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: left;">Category</th>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: right;">Qty Sold</th>
                                    </tr>
                                </thead>
                                <tbody id="fast-moving-tbody">
                                    <tr>
                                        <td colspan="3" style="text-align: center; padding: 20px; color: var(--text-muted);">No sales data available.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Highest Revenue Items Card -->
                    <div class="panel-card" style="background: rgba(255, 255, 255, 0.01); border-color: var(--card-border); padding: 20px;">
                        <h3 class="panel-title" style="font-size: 16px; margin-bottom: 15px;">💰 Highest Revenue Products</h3>
                        <div style="overflow-x: auto;">
                            <table id="high-revenue-table" style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: left;">Product</th>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: left;">Category</th>
                                        <th style="font-size: 11px; padding: 10px 8px; text-align: right;">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="high-revenue-tbody">
                                    <tr>
                                        <td colspan="3" style="text-align: center; padding: 20px; color: var(--text-muted);">No sales data available.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            
        </div>

        <!-- Waiter Performance Tab -->
        <?php
            $waiterDefaultStartDate = $shopShiftWin['start_date'];
            $waiterDefaultEndDate = $shopShiftWin['end_date'];
        ?>
        <div id="waiter_report" class="tab-content">
            <div class="panel-card">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                    <div>
                        <h2 class="panel-title" style="margin-bottom:4px;">🤵 Waiter Performance Report</h2>
                        <p style="font-size:12px; color:var(--text-muted); margin:0;">Filter by shift date &amp; time (configured: <?= htmlspecialchars($shopShiftCfg['start_label'] . ' to ' . $shopShiftCfg['end_label']) ?>) and sort by order timestamps.</p>
                    </div>
                    <button onclick="exportWaiterPerformanceToExcel()" class="btn-checkout" style="padding: 9px 18px; font-size: 13px; background: var(--accent-green); border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                        📥 Export to Excel (CSV)
                    </button>
                </div>

                <!-- Quick Shift Presets -->
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:14px; padding:10px 12px; background:rgba(15,23,42,0.03); border:1px solid rgba(148,163,184,0.2); border-radius:10px;">
                    <span style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px;">⚡ Quick Shifts:</span>
                    <button type="button" class="waiter-shift-btn active" data-preset="current" onclick="setWaiterShiftPreset('current', this)" style="padding:6px 12px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid #6366f1; background:#6366f1; color:#fff; cursor:pointer;">🌙 Current Shift (<?= htmlspecialchars($shopShiftCfg['start_label'] . ' - ' . $shopShiftCfg['end_label']) ?>)</button>
                    <button type="button" class="waiter-shift-btn" data-preset="yesterday_shift" onclick="setWaiterShiftPreset('yesterday_shift', this)" style="padding:6px 12px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid rgba(148,163,184,0.35); background:transparent; color:inherit; cursor:pointer;">🌙 Yesterday Shift (<?= htmlspecialchars($shopShiftCfg['label']) ?>)</button>
                    <button type="button" class="waiter-shift-btn" data-preset="today" onclick="setWaiterShiftPreset('today', this)" style="padding:6px 12px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid rgba(148,163,184,0.35); background:transparent; color:inherit; cursor:pointer;">☀️ Today Full Day (00:00 - 23:59)</button>
                    <button type="button" class="waiter-shift-btn" data-preset="yesterday" onclick="setWaiterShiftPreset('yesterday', this)" style="padding:6px 12px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid rgba(148,163,184,0.35); background:transparent; color:inherit; cursor:pointer;">📅 Yesterday Full Day</button>
                    <button type="button" class="waiter-shift-btn" data-preset="last30" onclick="setWaiterShiftPreset('last30', this)" style="padding:6px 12px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid rgba(148,163,184,0.35); background:transparent; color:inherit; cursor:pointer;">📆 Last 30 Days</button>
                </div>
                
                <!-- Filter Section -->
                <div class="dt-header" style="margin-bottom: 16px; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: flex-end;">
                    <div style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">From Date</label>
                            <input type="date" id="waiter-start-date" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 138px; margin-bottom: 0;" value="<?= $waiterDefaultStartDate ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">From Time</label>
                            <input type="time" id="waiter-start-time" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 118px; margin-bottom: 0;" value="<?= htmlspecialchars($shopShiftCfg['start_time']) ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">To Date</label>
                            <input type="date" id="waiter-end-date" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 138px; margin-bottom: 0;" value="<?= $waiterDefaultEndDate ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">To Time</label>
                            <input type="time" id="waiter-end-time" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 118px; margin-bottom: 0;" value="<?= htmlspecialchars($shopShiftCfg['end_time']) ?>">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" style="font-size: 11px; margin-bottom: 2px;">Sort By</label>
                            <select id="waiter-table-sort" onchange="applyWaiterTableSort()" class="form-input" style="padding: 8px 10px; font-size: 13px; width: 205px; margin-bottom: 0;">
                                <option value="last_order_desc">🕒 Last Order Time (Latest First)</option>
                                <option value="last_order_asc">🕒 Last Order Time (Oldest First)</option>
                                <option value="first_order_asc">🕒 First Order Time (Earliest First)</option>
                                <option value="first_order_desc">🕒 First Order Time (Latest First)</option>
                                <option value="revenue_desc" selected>💰 Total Revenue (High → Low)</option>
                                <option value="orders_desc">🧾 Orders Taken (High → Low)</option>
                            </select>
                        </div>
                        <button onclick="loadWaiterPerformanceReport()" class="btn-primary" style="padding: 9px 20px; font-size: 13px; box-shadow: none;">
                            🔍 Filter Report
                        </button>
                    </div>
                    <div id="waiter-period-badge" style="font-size:12px; font-weight:600; color:var(--text-muted); padding:7px 12px; border-radius:8px; border:1px dashed rgba(148,163,184,0.35);">
                        📅 <?= $waiterDefaultStartDate ?> <?= htmlspecialchars($shopShiftCfg['start_time']) ?>:00 → <?= $waiterDefaultEndDate ?> <?= htmlspecialchars($shopShiftCfg['end_time']) ?>:59
                    </div>
                </div>

                <!-- Report Table -->
                <div style="overflow-x: auto; margin-top: 10px;">
                    <table id="waiter-performance-table" style="width:100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Waiter ID</th>
                                <th style="text-align: left;">Waiter Name</th>
                                <th style="text-align: left;">Username</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: right;">Orders Taken</th>
                                <th style="text-align: right;">Paid Orders</th>
                                <th style="text-align: right;">Cancelled</th>
                                <th style="text-align: center;">First Order Time</th>
                                <th style="text-align: center;">Last Order Time</th>
                                <th style="text-align: right;">Total Revenue</th>
                                <th style="text-align: center;">Time Log</th>
                            </tr>
                        </thead>
                        <tbody id="waiter-performance-table-body">
                            <tr>
                                <td colspan="11" style="text-align: center; padding: 30px; color: var(--text-muted);">Please select a shift date &amp; time range and click filter to generate report.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Waiter Orders Time Breakdown Modal -->
            <style>
                #waiter-orders-modal .waiter-modal-card {
                    background: #111827;
                    color: #f3f4f6;
                    border: 1px solid #374151;
                    border-radius: 14px;
                    width: 100%;
                    max-width: 920px;
                    max-height: 85vh;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
                }
                body.light-theme #waiter-orders-modal .waiter-modal-card {
                    background: #ffffff;
                    color: #111827;
                    border: 1px solid #d1d5db;
                }
                #waiter-orders-modal .waiter-modal-header {
                    padding: 16px 20px;
                    border-bottom: 1px solid #374151;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 12px;
                    flex-wrap: wrap;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-header {
                    border-bottom-color: #e5e7eb;
                }
                #waiter-orders-modal .waiter-modal-period {
                    font-size: 12px;
                    color: #9ca3af;
                    margin-top: 3px;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-period {
                    color: #4b5563;
                }
                #waiter-orders-modal .waiter-modal-summary {
                    padding: 10px 20px;
                    background: #1f2937;
                    color: #e5e7eb;
                    border-bottom: 1px solid #374151;
                    display: flex;
                    gap: 20px;
                    flex-wrap: wrap;
                    font-size: 12px;
                    font-weight: 600;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-summary {
                    background: #eef2ff;
                    color: #1e293b;
                    border-bottom-color: #c7d2fe;
                }
                #waiter-orders-modal .waiter-modal-close-btn {
                    padding: 7px 14px;
                    font-size: 12px;
                    font-weight: 700;
                    border-radius: 8px;
                    border: 1px solid #4b5563;
                    background: #374151;
                    color: #f9fafb;
                    cursor: pointer;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-close-btn {
                    border-color: #d1d5db;
                    background: #f3f4f6;
                    color: #111827;
                }
                #waiter-orders-modal .waiter-modal-table th {
                    position: sticky;
                    top: 0;
                    z-index: 2;
                    background: #1f2937;
                    color: #e5e7eb;
                    padding: 10px;
                    font-size: 12px;
                    text-transform: uppercase;
                    letter-spacing: 0.4px;
                    border-bottom: 1px solid #374151;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-table th {
                    background: #f3f4f6;
                    color: #374151;
                    border-bottom-color: #d1d5db;
                }
                #waiter-orders-modal .waiter-modal-table td {
                    color: #f3f4f6;
                    border-bottom: 1px solid #1f2937;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-table td {
                    color: #111827;
                    border-bottom-color: #e5e7eb;
                }
                body.light-theme #waiter-orders-modal .waiter-modal-table tbody tr:hover {
                    background: #f9fafb;
                }
            </style>
            <div id="waiter-orders-modal" onclick="if(event.target === this) closeWaiterOrdersModal()" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.72); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; padding:16px;">
                <div class="waiter-modal-card">
                    <div class="waiter-modal-header">
                        <div>
                            <h3 id="waiter-orders-modal-title" style="margin:0; font-size:17px; font-weight:700;">🕒 Waiter Orders Timeline</h3>
                            <div id="waiter-orders-modal-period" class="waiter-modal-period"></div>
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <button type="button" id="waiter-orders-sort-btn" onclick="toggleWaiterOrdersSort()" style="padding:7px 14px; font-size:12px; font-weight:600; border-radius:8px; border:1px solid #4f46e5; background:#4f46e5; color:#ffffff; cursor:pointer;">
                                🔽 Time: Latest First (DESC)
                            </button>
                            <button type="button" onclick="closeWaiterOrdersModal()" class="waiter-modal-close-btn">✕ Close</button>
                        </div>
                    </div>
                    <div id="waiter-orders-modal-summary" class="waiter-modal-summary"></div>
                    <div style="padding:14px 20px; overflow:auto; flex:1;">
                        <table class="waiter-modal-table" style="width:100%; border-collapse:collapse; font-size:13px;">
                            <thead>
                                <tr style="text-align:left;">
                                    <th>Order #</th>
                                    <th>Order Time</th>
                                    <th>Type / Table</th>
                                    <th>Order Status</th>
                                    <th>Payment</th>
                                    <th style="text-align:right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody id="waiter-orders-modal-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include 'admin_suppliers.php'; ?>
        <?php include 'admin_inventory.php'; ?>
        <?php include 'admin_kpi.php'; ?>
        <?php include 'admin_recipe.php'; ?>

        <!-- Platforms Tab -->
        <div id="platforms" class="tab-content">
            <div class="grid-2">
                <div class="panel-card">
                    <h2 class="panel-title" id="platform-form-title">Add Online Platform</h2>
                    <form action="admin/platforms" method="POST">
                        <input type="hidden" name="id" id="platform-id" value="">
                        <div class="form-group">
                            <label class="form-label">Platform Name</label>
                            <input class="form-input" type="text" name="name" id="platform-name" placeholder="e.g. Talabat, Jahez" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Price Markup (%)</label>
                            <input class="form-input" type="number" step="0.01" min="0" max="100" name="markup_percent" id="platform-markup" placeholder="e.g. 30 for 30%" value="0">
                            <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 4px;">
                                Automatically increases menu item prices by this percentage when this platform is selected in POS (e.g. 2 BD + 30% = 2.600 BD).
                            </small>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <button type="submit" id="platform-submit-btn" class="btn-primary">Add Platform</button>
                            <button type="button" id="platform-cancel-btn" class="btn-secondary" style="display:none; background: rgba(255,255,255,0.08); border: 1px solid var(--card-border); color: var(--text-color); padding: 8px 16px; border-radius: 8px; cursor: pointer;" onclick="cancelPlatformEdit()">Cancel</button>
                        </div>
                    </form>
                </div>

                <div class="panel-card">
                    <h2 class="panel-title">Active Platforms</h2>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Markup (%)</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($platforms)): ?>
                                <?php foreach ($platforms as $platform): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($platform['name']) ?></strong></td>
                                        <td>
                                            <span style="font-weight:700; color: #818cf8; background: rgba(99,102,241,0.1); padding: 4px 8px; border-radius: 6px; font-size: 12px; display: inline-block;">
                                                +<?= number_format((float)($platform['markup_percent'] ?? 0), 2) ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <label class="toggle-switch">
                                                <input type="checkbox" id="platform-status-<?= $platform['id'] ?>" <?= $platform['status'] === 'active' ? 'checked' : '' ?> onchange="togglePlatformAJAX(<?= $platform['id'] ?>, this)">
                                                <span class="toggle-slider"></span>
                                            </label>
                                            <span id="platform-status-label-<?= $platform['id'] ?>" style="margin-left: 10px; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:600; background: <?= $platform['status'] === 'active' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' ?>; color: <?= $platform['status'] === 'active' ? '#10b981' : '#ef4444' ?>; vertical-align: middle;">
                                                <?= ucfirst($platform['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display:flex; gap:8px;">
                                                <button type="button" onclick="editPlatform(<?= htmlspecialchars(json_encode($platform), ENT_QUOTES, 'UTF-8') ?>)" style="background: rgba(99, 102, 241, 0.1); color: #818cf8; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">Edit</button>
                                                <form action="admin/platforms/delete/<?= $platform['id'] ?>" method="POST" style="display:inline;" class="confirm-delete">
                                                    <button type="submit" class="btn-delete" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="empty-state">No platforms added yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <div class="admin-footer" style="padding: 18px 20px; text-align: center; font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--card-border); margin-top: 30px; width: 100%;">
            Powered By <a href="javascript:void(0)" onclick="openSandsModal()" style="color: #818cf8; text-decoration: none; font-weight: 600;">SaNDS Lab</a>. All rights reserved to <?= htmlspecialchars($settings['restaurant_name']) ?>
        </div>
    </div>

    <!-- SaNDS Lab Popup Modal -->
    <div id="sands-modal" class="modal-sands" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 15, 25, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 2000; align-items: center; justify-content: center;">
        <div class="modal-sands-content" style="background: #ffffff; border: 1px solid rgba(0, 0, 0, 0.08); padding: 35px 25px; border-radius: 24px; text-align: center; max-width: 340px; width: 90%; box-shadow: 0 20px 50px rgba(0,0,0,0.2); position: relative; color: #1f2937;">
            <button onclick="closeSandsModal()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: #6b7280; font-size: 24px; cursor: pointer; line-height: 1;">&times;</button>
            <div style="margin-bottom: 20px;">
                <img src="/logos/SaNDSLab-LogoNewUpdated.png" alt="SaNDS Lab Logo" style="max-width: 220px; height: auto; display: block; margin: 0 auto;">
            </div>
            <h3 style="font-size: 20px; font-weight: 800; color: #1f2937; margin-bottom: 5px; letter-spacing: -0.5px;">SaNDS Lab</h3>
            <p style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px;">Custom Software Developers</p>
            <p style="font-size: 11px; font-weight: 700; color: #7c3aed; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 1.5px;">AI Powered</p>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="https://www.sandslab.com" target="_blank" style="display: block; width: 100%; background: var(--primary-grad); border: none; padding: 12px; border-radius: 12px; font-family: inherit; color: white; font-size: 14px; font-weight: 600; text-decoration: none; text-align: center; box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3); transition: all 0.3s;">
                    🌐 Visit Website
                </a>
                <a href="https://wa.me/97335078079" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background: #25d366; border: none; padding: 12px; border-radius: 12px; font-family: inherit; color: white; font-size: 14px; font-weight: 600; text-decoration: none; text-align: center; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3); transition: all 0.3s;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.503-5.739-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.864.002-2.637-1.03-5.118-2.91-6.999-1.88-1.882-4.36-2.914-7.001-2.915-5.442 0-9.867 4.42-9.871 9.866-.002 2.015.528 3.985 1.536 5.736l-.991 3.616 3.7-.977zm11.452-6.52c-.29-.145-1.716-.847-1.982-.944-.265-.098-.458-.146-.65.145-.193.292-.748.944-.917 1.138-.17.19-.338.213-.628.068-.29-.145-1.226-.452-2.336-1.443-.864-.77-1.447-1.722-1.616-2.012-.17-.29-.018-.447.127-.59.13-.13.29-.338.435-.508.145-.17.193-.29.29-.483.097-.19.048-.36-.024-.505-.072-.145-.65-1.568-.89-2.146-.233-.56-.47-.483-.65-.492-.168-.008-.362-.01-.555-.01-.193 0-.507.072-.77.36-.266.29-1.014.992-1.014 2.42 0 1.427 1.038 2.805 1.182 3 .145.195 2.043 3.12 4.95 4.377.69.298 1.23.477 1.65.61.693.22 1.325.19 1.822.115.555-.083 1.716-.7 1.96-1.375.242-.676.242-1.256.17-1.376-.073-.12-.266-.194-.556-.34z"/></svg>
                    Contact Now
                </a>
                <button onclick="openSandsProductsModal()" style="display: block; width: 100%; border: none; cursor: pointer; background: linear-gradient(135deg, #3b82f6, #06b6d4); padding: 12px; border-radius: 12px; color: white; font-size: 14px; font-weight: 600; box-shadow: 0 4px 12px rgba(59,130,246,0.3); text-align: center; margin-top: 12px;">🚀 Our Latest Products</button>
            </div>
        </div>
    </div>

    <!-- SaNDS Lab Products Modal -->
    <div id="sands-products-modal" class="modal-sands" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 15, 25, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 2005; align-items: center; justify-content: center;">
        <div class="modal-sands-content" style="background: #ffffff; border: 1px solid rgba(0,0,0,0.08); padding: 30px 20px; border-radius: 24px; text-align: left; max-width: 600px; width: 95%; max-height: 80vh; display: flex; flex-direction: column; box-shadow: 0 20px 50px rgba(0,0,0,0.2); position: relative; color: #1f2937;">
            <button onclick="closeSandsProductsModal()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: #6b7280; font-size: 24px; cursor: pointer; line-height: 1; z-index: 10;">&times;</button>
            <h3 style="font-size: 20px; font-weight: 800; color: #1f2937; margin-bottom: 5px; text-align: center;">Our Latest Products</h3>
            <p style="font-size: 12px; color: #6b7280; text-align: center; margin-bottom: 20px;">Discover the innovative solutions by SaNDS Lab</p>
            
            <div id="sands-products-list" style="overflow-y: auto; padding-right: 5px; display: flex; flex-direction: column; gap: 15px; flex: 1;">
                <div style="text-align: center; color: #6b7280; padding: 20px;">Loading products...</div>
            </div>
        </div>
    </div>

    <script>
        const isSuperAdmin = <?= (($_SESSION['username'] ?? '') === 'superadmin') ? 'true' : 'false' ?>;
        const canCancel = <?= (in_array(($_SESSION['username'] ?? ''), ['superadmin', 'admin', 'counter']) || in_array(($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''), ['admin', 'counter', 'cashier'])) ? 'true' : 'false' ?>;

        function openSandsProductsModal() {
            closeSandsModal();
            document.getElementById('sands-products-modal').style.display = 'flex';
            const listContainer = document.getElementById('sands-products-list');
            listContainer.innerHTML = '<div style="text-align: center; color: #6b7280; padding: 20px;">Loading products...</div>';
            
            fetch('/get_latest_products.php')
                .then(res => res.json())
                .then(data => {
                    if (data.status && data.data) {
                        let html = '';
                        data.data.forEach(p => {
                            html += `
                                <div style="border: 1px solid #e5e7eb; border-radius: 12px; padding: 15px; background: #f9fafb; transition: all 0.2s;">
                                    <h4 style="margin: 0 0 5px 0; font-size: 16px; color: #111827;">${p.product_name}</h4>
                                    <p style="margin: 0 0 10px 0; font-size: 12px; color: #4b5563; line-height: 1.4;">${p.product_discription}</p>
                                    <a href="${p.web_link}" target="_blank" style="display: inline-block; background: #6366f1; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600;">Explore Product</a>
                                </div>
                            `;
                        });
                        listContainer.innerHTML = html;
                    } else {
                        listContainer.innerHTML = '<div style="text-align: center; color: #ef4444; padding: 20px;">Failed to load products.</div>';
                    }
                })
                .catch(err => {
                    listContainer.innerHTML = '<div style="text-align: center; color: #ef4444; padding: 20px;">Error loading products.</div>';
                });
        }
        function closeSandsProductsModal() {
            document.getElementById('sands-products-modal').style.display = 'none';
            openSandsModal();
        }
    </script>

    <!-- Cropper Modal -->
    <div id="cropper-modal" class="modal">
        <div class="modal-content" style="max-width: 600px; width: 90%; text-align: left;">
            <h3 style="margin-bottom: 5px;">✂ Crop Image (High Definition)</h3>
            <p style="color: var(--text-muted); font-size:13px; margin-bottom: 20px;">Crop your image. It will be saved in high definition (up to 1200×1200 px) with crisp clarity for all mobile and desktop screens.</p>
            <div style="max-height: 380px; width: 100%; overflow: hidden; background: #000; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; justify-content: center;">
                <img id="cropper-image" src="" style="max-width: 100%; max-height: 350px; display: block;">
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="cancelCropping()" class="modal-close" style="margin-top:0; background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); padding: 8px 16px; border-radius: 10px;">Cancel</button>
                <button type="button" onclick="confirmCropping()" class="btn-primary" style="padding: 8px 20px; border-radius: 10px;">Crop & Save</button>
            </div>
        </div>
    </div>

    <!-- QR Code Preview Modal -->
    <div id="qr-modal" class="modal">
        <div class="modal-content">
            <h3 style="margin-bottom: 15px;" id="qr-modal-title">Table QR Code</h3>
            <div id="qr-container" style="background: white; padding: 15px; display: inline-block; border-radius: 12px; margin-bottom: 15px;">
                <!-- QR Image loaded by JS -->
            </div>
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 15px;">Scan this QR code with a mobile device to access customer self-ordering menu.</p>
            <div>
                <button id="qr-download-link" type="button" class="btn-primary" style="display:inline-block; border: none; cursor: pointer; text-decoration:none; margin-right:10px;">Download</button>
                <button onclick="closeQrCode()" class="modal-close" style="margin-top:0;">Close</button>
            </div>
        </div>
    </div>


    <script>
        function switchTab(tabId) {
            localStorage.setItem('admin_active_tab', tabId);
            
            document.querySelectorAll('.tab-btn').forEach(btn => {
                if (btn.getAttribute('onclick') === `switchTab('${tabId}')`) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                if (content.id === tabId) {
                    content.classList.add('active');
                } else {
                    content.classList.remove('active');
                }
            });

            if (tabId === 'closures') {
                fetchClosures();
            } else if (tabId === 'customers') {
                fetchAdminCustomers();
            } else if (tabId === 'tax_reports') {
                loadTaxReport();
            } else if (tabId === 'analytics') {
                loadAnalyticsReport();
            }
        }

        function fetchAdminCustomers() {
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/admin$/, '');

            fetch(rootPath + '/counter/customers')
                .then(res => res.json())
                .then(data => {
                    // Destroy DataTable instance if already exists
                    if ($.fn.DataTable.isDataTable('#admin-customers-table')) {
                        $('#admin-customers-table').DataTable().destroy();
                    }

                    const tbody = document.getElementById('admin-customers-table-body');
                    tbody.innerHTML = '';
                    window.adminCustomersData = data.customers || [];

                    if (data.customers && data.customers.length > 0) {
                        let html = '';
                        data.customers.forEach(c => {
                            const dateStr = new Date(c.created_at).toLocaleDateString([], { year: 'numeric', month: 'short', day: 'numeric' });
                            const spent = parseFloat(c.total_spent).toFixed(window.PRICE_DECIMALS || 3);
                            const discount = parseFloat(c.total_discount || 0).toFixed(window.PRICE_DECIMALS || 3);
                            const genderLabel = c.gender ? c.gender : '<span style="color:var(--text-muted); font-style:italic;">Not Specified</span>';
                            
                            html += `
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <td style="padding: 12px 15px; font-weight:600; text-align:left;">${escapeHtmlAdmin(c.name)}</td>
                                    <td style="padding: 12px 15px; text-align:left;">${escapeHtmlAdmin(c.mobile)}</td>
                                    <td style="padding: 12px 15px; text-align:left; font-size: 13px;">${genderLabel}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:600;">${c.visit_count}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:700; color:var(--accent-green);" class="price-text">${spent} ${cur}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:700; color:var(--accent-red);" class="price-text">${discount} ${cur}</td>
                                    <td style="padding: 12px 15px; text-align:right; color:var(--text-muted); font-size:13px;">${dateStr}</td>
                                    <td style="padding: 12px 15px; text-align:center; white-space:nowrap;">
                                        <button type="button" onclick="editAdminCustomer(${c.id})" style="background: rgba(99,102,241,0.14); color: #818cf8; border: 1px solid rgba(99,102,241,0.35); padding: 5px 10px; border-radius: 7px; font-size: 12px; font-weight: 700; cursor: pointer; margin-right: 4px;">Edit</button>
                                        <button type="button" onclick="deleteAdminCustomer(${c.id})" style="background: rgba(239,68,68,0.14); color: #ef4444; border: 1px solid rgba(239,68,68,0.35); padding: 5px 10px; border-radius: 7px; font-size: 12px; font-weight: 700; cursor: pointer;">Delete</button>
                                    </td>
                                </tr>
                            `;
                        });
                        tbody.innerHTML = html;
                    }

                    // Initialize DataTable
                    $('#admin-customers-table').DataTable({
                        order: [[4, 'desc']], // sort by total amount spent desc by default
                        pageLength: 10,
                        destroy: true,
                        columnDefs: [{ orderable: false, targets: 7 }],
                        dom: '<"dt-header"f>rt<"dt-footer"ip>',
                        language: {
                            search: "",
                            searchPlaceholder: "Search customers...",
                            emptyTable: "No registered customers found"
                        }
                    });
                })
                .catch(err => console.error('Error fetching customers list:', err));
        }

        function editAdminCustomer(id) {
            const cust = (window.adminCustomersData || []).find(c => parseInt(c.id, 10) === parseInt(id, 10));
            if (!cust) return;
            const isLight = document.body.classList.contains('light-theme');
            Swal.fire({
                title: 'Edit Customer',
                html: `
                    <div style="text-align:left; display:flex; flex-direction:column; gap:10px;">
                        <div>
                            <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Customer Name *</label>
                            <input id="swal-cust-name" class="swal2-input" style="margin:0; width:100%;" value="${escapeHtmlAdmin(cust.name)}">
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Mobile Number *</label>
                            <input id="swal-cust-mobile" class="swal2-input" style="margin:0; width:100%;" value="${escapeHtmlAdmin(cust.mobile)}">
                        </div>
                        <div>
                            <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Gender</label>
                            <select id="swal-cust-gender" class="swal2-select" style="margin:0; width:100%;">
                                <option value="" ${!cust.gender ? 'selected' : ''}>Not Specified</option>
                                <option value="Male" ${cust.gender === 'Male' ? 'selected' : ''}>Male</option>
                                <option value="Female" ${cust.gender === 'Female' ? 'selected' : ''}>Female</option>
                                <option value="Other" ${cust.gender === 'Other' ? 'selected' : ''}>Other</option>
                            </select>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Save Changes',
                confirmButtonColor: '#6366f1',
                background: isLight ? '#fff' : '#111827',
                color: isLight ? '#1f2937' : '#f3f4f6',
                preConfirm: () => {
                    const name = document.getElementById('swal-cust-name').value.trim();
                    const mobile = document.getElementById('swal-cust-mobile').value.trim();
                    const gender = document.getElementById('swal-cust-gender').value;
                    if (!name || !mobile) {
                        Swal.showValidationMessage('Name and Mobile Number are required.');
                        return false;
                    }
                    return { name, mobile, gender };
                }
            }).then(result => {
                if (!result.isConfirmed) return;
                const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                const rootPath = basePath.replace(/\/admin$/, '');
                fetch(rootPath + '/admin/customers/update/' + id, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(result.value)
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        fetchAdminCustomers();
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Customer updated', showConfirmButton: false, timer: 2000 });
                    } else {
                        Swal.fire('Error', res.error || 'Could not update customer', 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Network error', 'error'));
            });
        }

        function deleteAdminCustomer(id) {
            const cust = (window.adminCustomersData || []).find(c => parseInt(c.id, 10) === parseInt(id, 10));
            const label = cust ? cust.name : ('#' + id);
            const isLight = document.body.classList.contains('light-theme');
            Swal.fire({
                title: 'Delete Customer?',
                text: `Remove "${label}" from Registered Customers? Past bills will remain intact.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, Delete',
                background: isLight ? '#fff' : '#111827',
                color: isLight ? '#1f2937' : '#f3f4f6'
            }).then(result => {
                if (!result.isConfirmed) return;
                const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                const rootPath = basePath.replace(/\/admin$/, '');
                fetch(rootPath + '/admin/customers/delete/' + id, { method: 'POST' })
                    .then(r => r.json())
                    .then(res => {
                        if (res.success) {
                            fetchAdminCustomers();
                            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Customer deleted', showConfirmButton: false, timer: 2000 });
                        } else {
                            Swal.fire('Error', res.error || 'Could not delete customer', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Network error', 'error'));
            });
        }

        function exportAdminCustomersExcel() {
            const rows = window.adminCustomersData || [];
            if (!rows.length) {
                Swal.fire('No Data', 'No registered customers found to export.', 'warning');
                return;
            }
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const dec = window.PRICE_DECIMALS || 3;
            const wsData = [
                ['REGISTERED CUSTOMERS (LOYALTY DIRECTORY)'],
                ['Generated At:', new Date().toLocaleString()],
                ['Total Customers:', rows.length],
                [],
                ['Customer Name', 'Mobile Number', 'Gender', 'Total Visits', 'Total Spent (' + cur + ')', 'Total Discount (' + cur + ')', 'Signup Date']
            ];
            rows.forEach(c => {
                wsData.push([
                    c.name || '',
                    c.mobile || '',
                    c.gender || 'Not Specified',
                    parseInt(c.visit_count || 0, 10),
                    parseFloat(c.total_spent || 0).toFixed(dec),
                    parseFloat(c.total_discount || 0).toFixed(dec),
                    c.created_at ? new Date(c.created_at).toLocaleDateString() : ''
                ]);
            });
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.aoa_to_sheet(wsData);
            ws['!cols'] = [{ wch: 24 }, { wch: 18 }, { wch: 14 }, { wch: 14 }, { wch: 18 }, { wch: 18 }, { wch: 16 }];
            XLSX.utils.book_append_sheet(wb, ws, 'Customers');
            XLSX.writeFile(wb, `Registered_Customers_${new Date().toISOString().slice(0,10)}.xlsx`);
        }

        function exportAdminCustomersVcard() {
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/admin$/, '');
            window.location.href = rootPath + '/customers/export-vcard';
        }

        function escapeHtmlAdmin(str) {
            if (!str) return '';
            return str.toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function fetchClosures() {
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/admin$/, '');

            fetch(rootPath + '/counter/session/pending')
                .then(res => res.json())
                .then(data => {
                    renderPendingClosures(data.pending, cur, rootPath);
                    renderClosedShiftsHistory(data.history, cur);
                })
                .catch(err => console.error('Error fetching closures:', err));
        }

        function renderPendingClosures(pending, cur, rootPath) {
            const container = document.getElementById('pending-closures-container');
            if (!pending || pending.length === 0) {
                container.innerHTML = `
                    <p style="color: var(--text-muted); padding: 40px 0; text-align: center; font-size: 14px;">
                        🎉 No pending shift closures to verify. All active counters are operating normally.
                    </p>
                `;
                return;
            }

            let html = `
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--card-border);">
                            <th style="padding:12px; font-size:12px; text-align:left;">Cashier</th>
                            <th style="padding:12px; font-size:12px; text-align:left;">Shift Duration</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">System Calculated</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">Cashier Declared</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">Discrepancy</th>
                            <th style="padding:12px; font-size:12px; max-width:200px; text-align:left;">Cashier Notes</th>
                            <th style="padding:12px; font-size:12px; text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            pending.forEach(row => {
                const sysCash = parseFloat(row.cash_total);
                const sysCard = parseFloat(row.card_total);
                const sysQr = parseFloat(row.qr_total);
                const sysTotal = parseFloat(row.system_total);

                const colCash = parseFloat(row.collected_cash);
                const colCard = parseFloat(row.collected_card);
                const colQr = parseFloat(row.collected_qr);
                const colTotal = parseFloat(row.collected_total);

                const diffCash = colCash - sysCash;
                const diffCard = colCard - sysCard;
                const diffQr = colQr - sysQr;
                const diffTotal = colTotal - sysTotal;

                html += `
                    <tr style="border-bottom: 1px solid var(--card-border); vertical-align: top;">
                        <td style="padding: 16px 12px; font-weight: 700; font-size:14px; text-align:left;">${row.cashier_name}</td>
                        <td style="padding: 16px 12px; font-size: 13px; text-align:left;">
                            <div>📅 <strong>Start:</strong> ${formatDateTime(row.opened_at)}</div>
                            <div style="margin-top: 4px;">🏁 <strong>End:</strong> ${formatDateTime(row.close_requested_at)}</div>
                        </td>
                        <td style="padding: 16px 12px; text-align: right; font-size: 13px; font-family: monospace;">
                            <div>💵 Cash: ${sysCash.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div>💳 Card: ${sysCard.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div>📱 QR: ${sysQr.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div style="border-top:1px dashed var(--card-border); margin-top:4px; padding-top:4px; font-weight:700;">Total: ${sysTotal.toFixed(window.PRICE_DECIMALS || 3)}</div>
                        </td>
                        <td style="padding: 16px 12px; text-align: right; font-size: 13px; font-family: monospace;">
                            <div>💵 Cash: ${colCash.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div>💳 Card: ${colCard.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div>📱 QR: ${colQr.toFixed(window.PRICE_DECIMALS || 3)}</div>
                            <div style="border-top:1px dashed var(--card-border); margin-top:4px; padding-top:4px; font-weight:700;">Total: ${colTotal.toFixed(window.PRICE_DECIMALS || 3)}</div>
                        </td>
                        <td style="padding: 16px 12px; text-align: right; font-size: 13px; font-family: monospace;">
                            <div>Cash: ${formatDiscrepancy(diffCash, '')}</div>
                            <div>Card: ${formatDiscrepancy(diffCard, '')}</div>
                            <div>QR: ${formatDiscrepancy(diffQr, '')}</div>
                            <div style="border-top:1px dashed var(--card-border); margin-top:4px; padding-top:4px; font-weight:700;">Total: ${formatDiscrepancy(diffTotal, '')}</div>
                        </td>
                        <td style="padding: 16px 12px; font-size: 13px; max-width:200px; word-wrap: break-word; color: var(--text-muted); text-align:left;">
                            ${row.cashier_notes ? htmlspecialchars(row.cashier_notes) : '<i>No notes</i>'}
                        </td>
                        <td style="padding: 16px 12px; text-align: center;">
                            <button onclick="approveClosure(${row.id}, '${row.cashier_name}', ${colTotal.toFixed(window.PRICE_DECIMALS || 3)}, '${cur}', '${rootPath}')" class="btn-primary" style="padding: 6px 12px; font-size: 12px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: var(--accent-green); box-shadow: none; margin-bottom: 6px; width: 110px; cursor:pointer;">
                                Confirm & Close
                            </button>
                            <button onclick="rejectClosure(${row.id}, '${row.cashier_name}', '${rootPath}')" class="btn-delete" style="padding: 6px 12px; font-size: 12px; width: 110px; cursor:pointer;">
                                Reject & Reopen
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;
            container.innerHTML = html;
        }

        function renderClosedShiftsHistory(history, cur) {
            const container = document.getElementById('closed-shifts-history-container');
            if (!history || history.length === 0) {
                container.innerHTML = `
                    <p style="color: var(--text-muted); padding: 40px 0; text-align: center; font-size: 14px;">
                        No shift history records found.
                    </p>
                `;
                return;
            }

            let html = `
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--card-border);">
                            <th style="padding:12px; font-size:12px; text-align:left;">Cashier</th>
                            <th style="padding:12px; font-size:12px; text-align:left;">Opened At</th>
                            <th style="padding:12px; font-size:12px; text-align:left;">Closed At</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">System Total</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">Physical Declared</th>
                            <th style="padding:12px; font-size:12px; text-align:right;">Discrepancy</th>
                            <th style="padding:12px; font-size:12px; text-align:left;">Verified By</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            history.forEach(row => {
                const sysTotal = parseFloat(row.system_total);
                const colTotal = parseFloat(row.collected_total);
                const diffTotal = colTotal - sysTotal;

                html += `
                    <tr style="border-bottom: 1px solid var(--card-border);">
                        <td style="padding: 14px 12px; font-weight: 600; font-size:13px; text-align:left;">${row.cashier_name}</td>
                        <td style="padding: 14px 12px; font-size:13px; text-align:left;">${formatDateTime(row.opened_at)}</td>
                        <td style="padding: 14px 12px; font-size:13px; text-align:left;">${formatDateTime(row.closed_at)}</td>
                        <td style="padding: 14px 12px; text-align: right; font-family: monospace; font-size:13px;">${sysTotal.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                        <td style="padding: 14px 12px; text-align: right; font-family: monospace; font-size:13px;">${colTotal.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                        <td style="padding: 14px 12px; text-align: right; font-family: monospace; font-size:13px;">${formatDiscrepancy(diffTotal, cur)}</td>
                        <td style="padding: 14px 12px; font-size:13px; color: var(--text-muted); text-align:left;">
                            👤 ${row.approved_by_name || 'System Admin'}
                        </td>
                    </tr>
                `;
            });

            html += `
                    </tbody>
                </table>
            `;
            container.innerHTML = html;
        }

        function formatDateTime(dateStr) {
            if (!dateStr) return 'N/A';
            const date = new Date(dateStr.replace(' ', 'T'));
            return date.toLocaleDateString([], { month: 'short', day: 'numeric' }) + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function formatDiscrepancy(diff, cur) {
            const fd = parseFloat(diff).toFixed(window.PRICE_DECIMALS || 3);
            if (diff < 0) {
                return `<span style="color: var(--accent-red); font-weight: 700;">${fd} ${cur}</span>`;
            } else if (diff > 0) {
                return `<span style="color: var(--accent-green); font-weight: 700;">+${fd} ${cur}</span>`;
            } else {
                return `<span style="color: var(--text-muted);">${fd} ${cur}</span>`;
            }
        }

        function htmlspecialchars(str) {
            if (typeof str !== 'string') return '';
            return str
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function approveClosure(sessionId, cashierName, totalAmount, cur, rootPath) {
            Swal.fire({
                title: 'Confirm & Close Shift?',
                text: `Are you sure you want to approve the shift closure request from ${cashierName} for a total of ${totalAmount} ${cur}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Confirm Close',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(rootPath + '/counter/session/approve/' + sessionId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Closed!',
                                    text: 'Shift has been successfully closed and finalized.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                                fetchClosures(); // Refresh tables
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Failed to approve shift closure.',
                                    icon: 'error',
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                            }
                        })
                        .catch(err => console.error('Error approving closure:', err));
                }
            });
        }

        function rejectClosure(sessionId, cashierName, rootPath) {
            Swal.fire({
                title: 'Reject & Reopen Shift?',
                text: `Are you sure you want to reject the shift closure request from ${cashierName}? This will reopen their counter session so they can continue operating or re-submit their physical counts.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Reject & Reopen',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(rootPath + '/counter/session/reject/' + sessionId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Reopened!',
                                    text: 'Shift has been reopened for the cashier.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                                fetchClosures(); // Refresh tables
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Failed to reject shift closure.',
                                    icon: 'error',
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                            }
                        })
                        .catch(err => console.error('Error rejecting closure:', err));
                }
            });
        }

        function toggleTaxFields() {
            const taxType = document.getElementById('tax-type-select').value;
            if (taxType === 'VAT') {
                document.getElementById('vat-fields').style.display = 'block';
                document.getElementById('gst-fields').style.display = 'none';
            } else {
                document.getElementById('vat-fields').style.display = 'none';
                document.getElementById('gst-fields').style.display = 'grid';
            }
        }

        function editProduct(prod) {
            document.getElementById('prod-id').value = prod.id;
            document.getElementById('prod-category').value = prod.category_id;
            document.getElementById('prod-name').value = prod.name;
            document.getElementById('prod-price').value = prod.price;
            document.getElementById('prod-sort').value = prod.sort_order || '';
            document.getElementById('prod-desc').value = prod.description;
            document.getElementById('prod-available').checked = (parseInt(prod.is_available) === 1);
            document.getElementById('prod-counter-item').checked = (parseInt(prod.is_counter_item) === 1);
            
            document.getElementById('product-form-title').innerText = 'Edit Product: ' + prod.name;
            document.getElementById('btn-cancel-edit').style.display = 'inline-block';
            
            // Scroll to form
            document.getElementById('product-form').scrollIntoView({ behavior: 'smooth' });
        }

        function resetProductForm() {
            document.getElementById('prod-id').value = '';
            document.getElementById('product-form').reset();
            document.getElementById('prod-sort').value = '';
            document.getElementById('prod-counter-item').checked = false;
            document.getElementById('product-form-title').innerText = 'Add/Edit Product';
            document.getElementById('btn-cancel-edit').style.display = 'none';
            document.getElementById('cropped-image-data').value = '';
            document.getElementById('cropped-preview-container').style.display = 'none';
        }

        function editCategory(cat) {
            document.getElementById('cat-id').value = cat.id;
            document.getElementById('cat-form-title').innerText = 'Edit Category: ' + cat.name;
            document.getElementById('cat-name-input').value = cat.name;
            document.getElementById('cat-sort-input').value = cat.sort_order || '';
            document.getElementById('btn-cancel-cat-edit').style.display = 'inline-block';
            document.getElementById('cat-submit-btn').innerText = 'Save Category';

            // Show current preview if image exists
            const previewContainer = document.getElementById('cat-cropped-preview-container');
            const previewImg = document.getElementById('cat-cropped-preview-img');
            if (cat.image_url) {
                previewImg.src = cat.image_url;
                previewContainer.style.display = 'flex';
            } else {
                previewContainer.style.display = 'none';
            }
            
            // Scroll to form
            document.getElementById('category-form').scrollIntoView({ behavior: 'smooth' });
        }

        function resetCategoryForm() {
            document.getElementById('cat-id').value = '';
            document.getElementById('category-form').reset();
            document.getElementById('cat-sort-input').value = '';
            document.getElementById('cat-form-title').innerText = 'Add Category';
            document.getElementById('btn-cancel-cat-edit').style.display = 'none';
            document.getElementById('cat-cropped-image-data').value = '';
            document.getElementById('cat-cropped-preview-container').style.display = 'none';
            document.getElementById('cat-submit-btn').innerText = 'Add Category';
        }

        function reorderCategory(catId, direction) {
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            fetch(basePath + '/categories/reorder', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: catId, direction: direction })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Notice',
                        text: data.error || 'Cannot reorder further in this direction.',
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            })
            .catch(err => console.error('Error reordering category:', err));
        }

        let currentFilteredCatId = 'all';

        function reorderProduct(prodId, direction) {
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            fetch(basePath + '/products/reorder', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: prodId, direction: direction })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const filterLabel = document.getElementById('current-filter-label').innerText;
                    if (filterLabel && filterLabel !== 'Showing All' && currentFilteredCatId !== 'all') {
                        filterProductsByCategory(currentFilteredCatId, filterLabel);
                    } else {
                        window.location.reload();
                    }
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Notice',
                        text: data.error || 'Cannot reorder further in this direction.',
                        toast: true,
                        position: 'top-end',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            })
            .catch(err => console.error('Error reordering product:', err));
        }

        function showQrCode(tableNum) {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const path = window.location.pathname.replace('/admin', '');
            
            // Build the customer landing url
            const orderUrl = protocol + '//' + host + path + '/customer/' + tableNum;
            
            // Load QR using QR Server public API
            const qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(orderUrl);
            
            document.getElementById('qr-modal-title').innerText = 'Table ' + tableNum + ' QR Code';
            document.getElementById('qr-container').innerHTML = '<img src="' + qrImageUrl + '" alt="QR Code" style="width:200px; height:200px;">';
            
            const dlLink = document.getElementById('qr-download-link');
            dlLink.onclick = function() {
                downloadQrDirectly(orderUrl, 'Table_' + tableNum + '_QR.png');
            };

            document.getElementById('qr-modal').style.display = 'flex';
        }

        function closeQrCode() {
            document.getElementById('qr-modal').style.display = 'none';
        }

        function showWaiterLoginQr() {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const path = window.location.pathname.replace('/admin', '');
            const loginUrl = protocol + '//' + host + path + '/login';
            
            const qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(loginUrl);
            
            Swal.fire({
                title: '📱 Waiter Login Link',
                html: `
                    <div style="margin: 15px 0;">
                        <img src="${qrImageUrl}" alt="Login QR Code" style="width: 220px; height: 220px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 4px solid white;">
                        <p style="font-size: 13px; margin-top: 15px; color: var(--text-muted);">Scan this QR code with a waiter's phone camera to quickly access the system login page.</p>
                        <div style="background: rgba(0,0,0,0.05); padding: 8px 12px; border-radius: 8px; font-size: 12px; font-family: monospace; word-break: break-all; color: var(--text-color); border: 1px solid var(--card-border); margin-top: 10px;">
                            ${loginUrl}
                        </div>
                        <div style="margin-top: 16px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            <button type="button" onclick="downloadQrDirectly('${loginUrl}', 'Waiter_Login_QR.png', '1000x1000')" style="background: var(--primary-grad, #6366f1); color: white; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                                <span>📥 Download High-Res (1000x1000)</span>
                            </button>
                            <button type="button" onclick="printQrPoster('${loginUrl}', '📱 Waiter Login', 'Scan with phone camera to log in to system')" style="background: rgba(255,255,255,0.08); border: 1px solid var(--card-border, rgba(255,255,255,0.1)); color: var(--text-color, #f3f4f6); padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <span>🖨️ Print Standee</span>
                            </button>
                        </div>
                    </div>
                `,
                showConfirmButton: true,
                confirmButtonText: 'Done',
                confirmButtonColor: '#6366f1',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            });
        }

        // Global SweetAlert2 delete confirmation listener
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.classList.contains('confirm-delete')) {
                e.preventDefault(); // Stop form submission
                const form = e.target;
                const message = form.getAttribute('data-message') || 'Are you sure you want to delete this?';
                
                Swal.fire({
                    title: 'Confirm Delete',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#4b5563',
                    confirmButtonText: 'Yes, delete it',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const btn = form.querySelector('button[type="submit"]');
                        if (btn && typeof Ladda !== 'undefined') {
                            const l = Ladda.create(btn);
                            l.start();
                        }
                        form.submit(); // Submit form
                    }
                });
            }
        });

        let cropper = null;
        let croppingTarget = null; // 'product' or 'category'

        // Product image listener
        document.getElementById('prod-image-input').addEventListener('change', function(e) {
            initCropper(e, 'product');
        });

        // Category image listener
        document.getElementById('cat-image-input').addEventListener('change', function(e) {
            initCropper(e, 'category');
        });

        function initCropper(e, target) {
            const files = e.target.files;
            if (files && files.length > 0) {
                croppingTarget = target;
                const file = files[0];
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.getElementById('cropper-image');
                    img.src = event.target.result;
                    
                    document.getElementById('cropper-modal').style.display = 'flex';
                    
                    if (cropper) {
                        cropper.destroy();
                    }
                    
                    const ratio = target === 'product' ? 1 : 2;
                    cropper = new Cropper(img, {
                        aspectRatio: ratio,
                        viewMode: 1,
                        autoCropArea: 1,
                        background: false
                    });
                };
                reader.readAsDataURL(file);
            }
        }

        function confirmCropping() {
            if (!cropper) return;
            
            const isProduct = (croppingTarget === 'product');
            const cropData = cropper.getData(true);
            
            // High-definition target dimensions (1200x1200 for products, 1600x800 for category banners)
            let outWidth = isProduct ? 1200 : 1600;
            let outHeight = isProduct ? 1200 : 800;
            
            // If the source crop region is between 600px and the high target, maintain the source dimension without artificial upsampling
            if (cropData && cropData.width && cropData.width < outWidth) {
                outWidth = Math.max(Math.round(cropData.width), isProduct ? 800 : 1000);
                outHeight = isProduct ? outWidth : Math.round(outWidth / 2);
            }
            
            const canvas = cropper.getCroppedCanvas({
                width: outWidth,
                height: outHeight,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });
            
            if (canvas) {
                // High-fidelity JPEG compression (0.92) for sharp, crystal-clear display on all screens
                const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                
                if (croppingTarget === 'product') {
                    document.getElementById('cropped-image-data').value = dataUrl;
                    document.getElementById('cropped-preview-img').src = dataUrl;
                    document.getElementById('cropped-preview-container').style.display = 'flex';
                } else {
                    document.getElementById('cat-cropped-image-data').value = dataUrl;
                    document.getElementById('cat-cropped-preview-img').src = dataUrl;
                    document.getElementById('cat-cropped-preview-container').style.display = 'flex';
                }
                
                document.getElementById('cropper-modal').style.display = 'none';
                
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            }
        }

        function cancelCropping() {
            document.getElementById('cropper-modal').style.display = 'none';
            if (croppingTarget === 'product') {
                document.getElementById('prod-image-input').value = '';
                document.getElementById('cropped-image-data').value = '';
                document.getElementById('cropped-preview-container').style.display = 'none';
            } else {
                document.getElementById('cat-image-input').value = '';
                document.getElementById('cat-cropped-image-data').value = '';
                document.getElementById('cat-cropped-preview-container').style.display = 'none';
            }
            
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        let productsTable = null;

        function filterProductsByCategory(catId, label) {
            document.getElementById('current-filter-label').innerText = label;
            currentFilteredCatId = catId;
            
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            
            fetch(basePath + '/products/list?category_id=' + catId)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.querySelector('#products-table tbody');
                    
                    if (productsTable) {
                        productsTable.destroy();
                    }
                    
                    let html = '';
                    const currencyCode = '<?= htmlspecialchars($settings['currency_code']) ?>';
                    data.products.forEach(prod => {
                        const imgHtml = prod.image_url 
                            ? `<img src="${prod.image_url}" class="img-preview-mini">`
                            : `<div style="width: 40px; height: 40px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--text-muted);">None</div>`;
                        
                        const price = parseFloat(prod.price).toFixed(window.PRICE_DECIMALS || 3);
                        const sortNum = parseInt(prod.sort_order) || 1;
                        
                        html += `
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 6px;">
                                        <span style="background: rgba(16, 185, 129, 0.15); color: #10b981; font-weight: 700; font-size: 11px; padding: 2px 7px; border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.25);">#${sortNum}</span>
                                        <div style="display: inline-flex; flex-direction: column; gap: 2px;">
                                            <button type="button" onclick="reorderProduct(${prod.id}, 'up')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Up">▲</button>
                                            <button type="button" onclick="reorderProduct(${prod.id}, 'down')" style="padding: 2px 5px; font-size: 9px; line-height: 1; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--text-color); cursor: pointer;" title="Move Down">▼</button>
                                        </div>
                                    </div>
                                </td>
                                <td>${imgHtml}</td>
                                <td>
                                    <div style="font-weight: 600;">${htmlspecialchars(prod.name)}</div>
                                    <small style="color: var(--text-muted); font-size: 11px;">${htmlspecialchars(prod.description || '')}</small>
                                </td>
                                <td>${htmlspecialchars(prod.category_name)}</td>
                                <td style="font-family: monospace; font-weight: 600;">${price} ${currencyCode}</td>
                                <td>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <button class="btn-primary" style="padding: 6px 10px; font-size: 12px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); color: #818cf8; box-shadow: none; display: inline-flex; align-items: center; justify-content: center;" 
                                                onclick='editProduct(${JSON.stringify(prod)})' title="Edit Product">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>
                                        <button class="btn-primary" style="padding: 6px 10px; font-size: 12px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #10b981; box-shadow: none; display: inline-flex; align-items: center; justify-content: center;" 
                                                onclick='manageRecipe(${JSON.stringify(prod)})' title="Manage Recipe">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                            </svg>
                                        </button>
                                        <form action="admin/products/delete/${prod.id}" method="POST" style="display:inline;" class="confirm-delete" data-message="Delete this product?">
                                            <button type="submit" class="btn-delete" style="padding: 6px 10px; display: inline-flex; align-items: center; justify-content: center;" title="Delete Product">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                    
                    tbody.innerHTML = html;
                    
                    productsTable = $('#products-table').DataTable({
                        dom: '<"dt-header"f>rt<"dt-footer"ip>',
                        pageLength: 15,
                        lengthChange: false,
                        order: [],
                        language: {
                            search: "🔍 Search:"
                        }
                    });
                })
                .catch(err => console.error('Error filtering products:', err));
        }

        let transactionsReportTable = null;
        let currentTransactionsData = [];
        let currentTransCat = 'all';

        function filterTransactionsTab(cat) {
            document.querySelectorAll('.trans-tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelector(`.trans-tab-btn[data-cat="${cat}"]`).classList.add('active');
            currentTransCat = cat;
            renderTransactionsTable();
        }

        function getFilteredTransactionsData() {
            if (currentTransCat === 'cancelled') {
                return currentTransactionsData.filter(t => t.is_cancelled || (t.status || '').toLowerCase() === 'cancelled');
            }
            if (currentTransCat === 'all') {
                return currentTransactionsData.filter(t => !t.is_cancelled && (t.status || '').toLowerCase() !== 'cancelled');
            }
            return currentTransactionsData.filter(t => (!t.is_cancelled && (t.status || '').toLowerCase() !== 'cancelled') && t.category === currentTransCat);
        }

        function getTransCategoryLabel(cat) {
            const labels = {
                all: 'All Active Orders',
                self_order: 'Self Orders',
                waiter_order: 'Waiter Orders',
                takeaway: 'Takeaway',
                online: 'Online Orders',
                cancelled: 'Cancelled Orders'
            };
            return labels[cat] || 'All Orders';
        }

        function renderTransactionsTable() {
            if (transactionsReportTable) {
                transactionsReportTable.destroy();
            }

            const tbody = document.getElementById('transactions-report-table-body');
            tbody.innerHTML = '';
            
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';

            // Update cancelled count badge
            const cancelledCount = currentTransactionsData.filter(t => t.is_cancelled || (t.status || '').toLowerCase() === 'cancelled').length;
            const badgeEl = document.getElementById('trans-cancelled-badge');
            if (badgeEl) badgeEl.innerText = cancelledCount;

            const filteredData = getFilteredTransactionsData();

            let totalSum = 0;

            filteredData.forEach(row => {
                totalSum += parseFloat(row.total || 0);
                
                let badgeClass = 'secondary';
                if(row.category === 'takeaway') badgeClass = 'warning';
                else if(row.category === 'online') badgeClass = 'info';
                else if(row.category === 'self_order') badgeClass = 'primary';

                let statusBadge = 'secondary';
                const st = (row.status || '').toLowerCase();
                const isCancelled = row.is_cancelled || st === 'cancelled';
                if(st === 'completed') statusBadge = 'success';
                else if(isCancelled) statusBadge = 'danger';
                else if(st === 'active') statusBadge = 'warning';

                let detailsHtml = escapeHtmlAdmin(row.details || '');
                if (isCancelled) {
                    const by = row.cancelled_by ? `Cancelled By: <strong>${escapeHtmlAdmin(row.cancelled_by)}</strong>` : 'Cancelled By: Admin';
                    const reason = row.cancellation_reason ? `<div style="font-size:11.5px; color:#ef4444; margin-top:2px;">📝 Reason: <em>${escapeHtmlAdmin(row.cancellation_reason)}</em></div>` : '';
                    const at = row.cancelled_at ? `<div style="font-size:10.5px; color:var(--text-muted); margin-top:1px;">🕒 ${row.cancelled_at}</div>` : '';
                    detailsHtml += `<div style="margin-top: 5px; padding: 4px 8px; background: rgba(239,68,68,0.08); border-radius: 6px; border: 1px dashed rgba(239,68,68,0.25); font-size: 11.5px;">${by}${reason}${at}</div>`;
                }

                let amountDisplay = `${parseFloat(row.total).toFixed(window.PRICE_DECIMALS || 3)} <small style="font-size: 0.7em; color: var(--text-muted);">${cur}</small>`;
                if (isCancelled) {
                    const orig = parseFloat(row.original_total || 0);
                    amountDisplay = `<div style="text-align: right;"><span style="color:#ef4444; text-decoration:line-through; font-size:11px; margin-right:4px;">${orig.toFixed(window.PRICE_DECIMALS || 3)}</span><span style="font-weight:700; color:var(--text-muted);">0.000</span> <small style="font-size: 0.7em; color: var(--text-muted);">${cur}</small></div>`;
                }

                const tr = document.createElement('tr');
                let payMethodDisplay = 'Pending';
                if ((row.payment_method||'').toLowerCase() === 'split' || row.raw_payment_method === 'split') {
                    const pCash = parseFloat(row.cash_amount || 0);
                    const pCard = parseFloat(row.card_amount || 0);
                    const pQr = parseFloat(row.qr_amount || 0);
                    const pOnline = parseFloat(row.online_amount || 0);
                    let parts = [];
                    if (pCash > 0) parts.push(`💵 ${pCash.toFixed(window.PRICE_DECIMALS || 3)}`);
                    if (pCard > 0) parts.push(`💳 ${pCard.toFixed(window.PRICE_DECIMALS || 3)}`);
                    if (pQr > 0) parts.push(`📱 ${pQr.toFixed(window.PRICE_DECIMALS || 3)}`);
                    if (pOnline > 0) parts.push(`🌐 ${pOnline.toFixed(window.PRICE_DECIMALS || 3)}`);
                    payMethodDisplay = `<span class="badge" style="background: rgba(99,102,241,0.15); color: #818cf8; font-size:11px;" title="${parts.join(' | ')}">🔀 Split</span><div style="font-size:10px; color:var(--text-muted); margin-top:2px;">${parts.join(', ')}</div>`;
                } else if (row.payment_method && row.payment_method !== 'Pending') {
                    const m = (row.payment_method || '').toLowerCase();
                    const icon = m.includes('cash') ? '💵' : (m.includes('card') ? '💳' : (m.includes('online') ? '🌐' : '📱'));
                    payMethodDisplay = `${icon} ${escapeHtmlAdmin(row.payment_method)}`;
                }

                let deliveryBadge = '';
                if (row.delivery_status) {
                    const dst = row.delivery_status;
                    const dDriver = escapeHtmlAdmin(row.delivery_driver_name || 'Driver');
                    const dCodAmt = parseFloat(row.delivery_cod_amount || row.total || 0).toFixed(window.PRICE_DECIMALS || 3);
                    const dIsCod = (row.delivery_payment_type === 'cod');
                    const dHanded = parseInt(row.delivery_cod_handed_over) === 1;

                    if (dst === 'pending_pickup') {
                        deliveryBadge = `<div style="margin-top:4px;"><span class="badge" style="background:rgba(2,132,199,0.15); color:#38bdf8; border:1px solid rgba(2,132,199,0.3); font-size:10px;">🚴 In Queue</span></div>`;
                    } else if (dst === 'out_for_delivery') {
                        deliveryBadge = `<div style="margin-top:4px;"><span class="badge" style="background:rgba(245,158,11,0.15); color:#f59e0b; border:1px solid rgba(245,158,11,0.3); font-size:10px;">🚴 On Way (${dDriver})</span></div>`;
                    } else if (dst === 'delivered') {
                        if (dIsCod && !dHanded) {
                            deliveryBadge = `<div style="margin-top:4px;"><button onclick="confirmAdminOrderCodHandover(${row.delivery_id}, ${row.order_id}, '${dDriver}', '${dCodAmt}')" style="background:rgba(234,179,8,0.2); border:1px solid #eab308; color:#eab308; padding:3px 7px; border-radius:6px; font-weight:800; font-size:10px; cursor:pointer;" title="Click to confirm COD handover">💵 Confirm COD (${dCodAmt})</button></div>`;
                        } else {
                            deliveryBadge = `<div style="margin-top:4px;"><span class="badge" style="background:rgba(16,185,129,0.15); color:#10b981; border:1px solid rgba(16,185,129,0.3); font-size:10px;">✅ Delivered</span></div>`;
                        }
                    }
                }

                tr.innerHTML = `
                    <td>#${row.order_id}</td>
                    <td>${row.created_at}</td>
                    <td><span class="badge ${badgeClass}">${(row.order_type||'').replace('_', ' ').toUpperCase()}</span></td>
                    <td>${detailsHtml}</td>
                    <td><span class="badge ${statusBadge}">${isCancelled ? 'CANCELLED' : (row.status || 'Unknown')}</span>${deliveryBadge}</td>
                    <td>${payMethodDisplay}</td>
                    <td class="price-text" style="font-weight:600; text-align:right;">${amountDisplay}</td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; align-items: center; gap: 6px; justify-content: center; flex-wrap: wrap;">
                            <button type="button" class="btn-action btn-print" onclick="viewOrderDetails(${row.order_id})" style="padding: 6px 12px; font-size: 12px; margin: 0; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                <span>📋</span> Order Details
                            </button>
                            ${(!isCancelled && canCancel) ? `
                                <button type="button" class="btn-action" onclick="cancelTransaction(${row.order_id})" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); border-radius: 6px; padding: 6px 10px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Cancel Transaction">
                                    <span>🚫</span> Cancel
                                </button>
                            ` : ''}
                            ${isSuperAdmin ? `
                                <button type="button" class="btn-action" onclick="deleteTransaction(${row.order_id})" style="background: #ef4444; color: white; border: none; border-radius: 6px; padding: 6px 10px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25);" title="Superadmin Only: Delete Transaction">
                                    <span>🗑️</span> Delete
                                </button>
                            ` : ''}
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            if ($.fn.DataTable.isDataTable('#transactions-report-table')) {
                $('#transactions-report-table').DataTable().destroy();
            }

            transactionsReportTable = $('#transactions-report-table').DataTable({
                destroy: true,
                dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                pageLength: 15,
                lengthChange: true,
                language: { search: "", searchPlaceholder: "Search transactions..." },
                order: [[1, 'desc']],
                columnDefs: [
                    { targets: 6, className: 'dt-right' },
                    { targets: 7, orderable: false, className: 'dt-center' }
                ]
            });

            document.getElementById('trans-total-amount').innerText = totalSum.toFixed(window.PRICE_DECIMALS || 3);
            document.getElementById('trans-total-count').innerText = filteredData.length;
        }

        function escapeHtmlAdmin(str) {
            if (str === null || str === undefined) return '';
            var div = document.createElement('div');
            div.innerText = str;
            return div.innerHTML;
        }

        let currentAdminViewOrderId = null;

        function confirmAdminOrderCodHandover(deliveryId, orderId, driverName, codAmount) {
            Swal.fire({
                title: '💵 Confirm COD Collection',
                html: `
                    <div style="text-align:center; font-size:14px; margin-top:10px;">
                        <div style="font-size:32px; margin-bottom:8px;">🤝</div>
                        <div>Driver: <strong style="color:var(--primary);">${escapeHtmlAdmin(driverName)}</strong></div>
                        <div style="font-size:22px; font-weight:800; color:var(--accent-green); margin:12px 0;">
                            ${codAmount} ${cur}
                        </div>
                        <div style="color:var(--text-muted); font-size:12px;">
                            Did the driver hand over this cash collection to the counter?
                            <br>This will clear the cash liability from the driver's wallet.
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm Collection',
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then(res => {
                if (res.isConfirmed) {
                    const formData = new FormData();
                    formData.append('delivery_id', deliveryId);

                    fetch(basePath + '/delivery/confirm-order-handover', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Collection Confirmed!',
                                text: `Received ${codAmount} ${cur} from ${driverName}. Driver liability cleared.`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            if (typeof loadTransactionsReport === 'function') loadTransactionsReport();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to confirm handover.', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Network request failed.', 'error'));
                }
            });
        }

        function viewOrderDetails(orderId) {
            currentAdminViewOrderId = orderId;
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/admin$/, '');
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';

            fetch(rootPath + '/admin/order/' + orderId)
                .then(res => res.json())
                .then(data => {
                    if (data.error || !data.order) {
                        Swal.fire({ title: 'Error', text: data.error || 'Failed to load order details', icon: 'error' });
                        return;
                    }
                    const o = data.order;
                    const settings = data.settings || {};
                    
                    document.getElementById('admin-modal-order-title').innerText = `📋 Order Details #${o.id}`;

                    let badgeClass = 'secondary';
                    if(o.order_type === 'take_away') badgeClass = 'warning';
                    else if(o.order_type === 'online') badgeClass = 'info';
                    else if(o.order_type === 'dine_in' && !o.waiter_id) badgeClass = 'primary';
                    
                    let statusBadge = 'secondary';
                    if((o.status||'').toLowerCase() === 'completed') statusBadge = 'success';
                    else if((o.status||'').toLowerCase() === 'cancelled') statusBadge = 'danger';
                    else if((o.status||'').toLowerCase() === 'active') statusBadge = 'warning';

                    let payBadge = '<span class="badge secondary">Payment Pending</span>';
                    if ((o.payment_method || '').toLowerCase() === 'split') {
                        const pCash = parseFloat(o.cash_amount || 0);
                        const pCard = parseFloat(o.card_amount || 0);
                        const pQr = parseFloat(o.qr_amount || 0);
                        let parts = [];
                        if (pCash > 0) parts.push(`Cash: ${pCash.toFixed(window.PRICE_DECIMALS || 3)}`);
                        if (pCard > 0) parts.push(`Card: ${pCard.toFixed(window.PRICE_DECIMALS || 3)}`);
                        if (pQr > 0) parts.push(`QR: ${pQr.toFixed(window.PRICE_DECIMALS || 3)}`);
                        payBadge = `<span class="badge success" style="background: rgba(99,102,241,0.2); color:#818cf8;">🔀 SPLIT (${parts.join(', ')})</span>`;
                    } else if (o.payment_method) {
                        payBadge = `<span class="badge success">💳 ${(o.payment_method).toUpperCase()}</span>`;
                    }

                    document.getElementById('admin-modal-order-badges').innerHTML = `
                        <span class="badge ${badgeClass}">${(o.order_type||'').replace('_', ' ').toUpperCase()}</span>
                        <span class="badge ${statusBadge}">${(o.status||'').toUpperCase()}</span>
                        ${payBadge}
                    `;

                    let detailDisplay = 'Dine In';
                    if (o.order_type === 'online') {
                        detailDisplay = `🌐 ${o.platform_name || 'Online'}${o.platform_order_number ? ' #' + o.platform_order_number : ''}`;
                    } else if (o.order_type === 'take_away') {
                        detailDisplay = `🛍️ Token #${o.token_number || o.id}`;
                    } else if (o.table_number) {
                        detailDisplay = `🍽️ Table T${o.table_number}`;
                    }

                    const dateStr = o.created_at ? new Date(o.created_at.replace(' ', 'T')).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }) : '-';

                    document.getElementById('admin-modal-order-meta').innerHTML = `
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">TYPE / LOCATION</span> <strong>${detailDisplay}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">CUSTOMER</span> <strong>${escapeHtmlAdmin(o.customer_name || 'Guest')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">MOBILE</span> <strong>${escapeHtmlAdmin(o.customer_mobile || '-')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">WAITER / SERVER</span> <strong>${escapeHtmlAdmin(o.waiter_name || 'Self-Order')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">DATE & TIME</span> <strong>${dateStr}</strong></div>
                    `;

                    const tbody = document.getElementById('admin-modal-items-body');
                    tbody.innerHTML = '';
                    if (o.items && o.items.length > 0) {
                        o.items.forEach(item => {
                            const price = parseFloat(item.price || 0);
                            const qty = parseInt(item.total_quantity || item.quantity || 1);
                            const sub = parseFloat(item.subtotal_price || (price * qty));
                            const notes = item.notes ? `<div style="font-size:11px; color:var(--accent-orange); margin-top:2px;">📝 ${escapeHtmlAdmin(item.notes)}</div>` : '';
                            tbody.innerHTML += `
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <td style="padding: 10px 12px; font-weight: 600;">${escapeHtmlAdmin(item.product_name || item.name)}${notes}</td>
                                    <td style="padding: 10px 12px; text-align: right;" class="price-text">${price.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 10px 12px; text-align: center; font-weight: 700;">${qty}</td>
                                    <td style="padding: 10px 12px; text-align: right; font-weight: 600;" class="price-text">${sub.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                </tr>
                            `;
                        });
                    } else {
                        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; padding: 25px; color:var(--text-muted);">No items found in this order.</td></tr>`;
                    }

                    const subtotal = parseFloat(o.subtotal || 0);
                    const taxAmount = parseFloat(o.tax_amount || 0);
                    const discountAmount = parseFloat(o.discount_amount || 0);
                    const grandTotal = parseFloat(o.grand_total || (subtotal + taxAmount - discountAmount));

                    let taxLabel = (settings.tax_type === 'GST') ? 'CGST + SGST' : `VAT (${settings.vat_percent || 10}%)`;

                    document.getElementById('admin-modal-totals-box').innerHTML = `
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">Subtotal:</span>
                            <span class="price-text" style="font-weight:600;">${subtotal.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">${taxLabel}:</span>
                            <span class="price-text" style="color:var(--accent-orange); font-weight:600;">+${taxAmount.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</span>
                        </div>
                        ${discountAmount > 0 ? `
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">Discount:</span>
                            <span class="price-text" style="color:var(--accent-red); font-weight:600;">-${discountAmount.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</span>
                        </div>` : ''}
                        <div style="display:flex; justify-content:space-between; border-top: 1px dashed var(--card-border); padding-top: 8px; margin-top: 6px; font-size: 16px; font-weight: 800;">
                            <span>Grand Total:</span>
                            <span class="price-text" style="color:var(--accent-green);">${grandTotal.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</span>
                        </div>
                    `;

                    const cancelBtn = document.getElementById('admin-modal-cancel-btn');
                    if (cancelBtn) {
                        if ((o.status || '').toLowerCase() === 'cancelled') {
                            cancelBtn.style.display = 'none';
                        } else {
                            cancelBtn.style.display = 'inline-flex';
                        }
                    }

                    document.getElementById('admin-modal-print-btn').onclick = function() {
                        printOrderReceipt(o.id);
                    };

                    document.getElementById('admin-order-details-modal').style.display = 'flex';
                })
                .catch(err => {
                    console.error('Error fetching order details:', err);
                    Swal.fire({ title: 'Error', text: 'An unexpected error occurred while loading order details.', icon: 'error' });
                });
        }

        function cancelCurrentModalTransaction() {
            if (currentAdminViewOrderId) {
                cancelTransaction(currentAdminViewOrderId, true);
            }
        }

        function cancelTransaction(orderId, fromModal = false) {
            if (!canCancel) {
                Swal.fire({
                    title: 'Access Denied',
                    text: 'Only Admins and Counter staff can cancel transactions.',
                    icon: 'error',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            Swal.fire({
                title: 'Cancel Transaction #' + orderId + '?',
                text: 'Please provide a reason or note for cancelling this transaction:',
                input: 'textarea',
                inputPlaceholder: 'Enter cancellation note / reason (e.g., Customer cancelled, Wrong billing, etc.)...',
                inputAttributes: {
                    'rows': 3,
                    'style': 'width: 100%; box-sizing: border-box; font-size: 13.5px; border-radius: 8px;'
                },
                inputValidator: (value) => {
                    if (!value || !value.trim()) {
                        return 'Cancellation note / reason is required!';
                    }
                },
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Cancel Order',
                cancelButtonText: 'Abort',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                showLoaderOnConfirm: true,
                preConfirm: (reason) => {
                    const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                    const rootPath = basePath.replace(/\/admin$/, '');
                    return fetch(rootPath + '/admin/transactions/cancel/' + orderId, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ reason: reason.trim() })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.error || 'Failed to cancel transaction');
                        }
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Cancellation failed: ${err.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        title: 'Cancelled Successfully!',
                        html: `
                            <div style="font-size: 13.5px; color: var(--text-color); line-height: 1.6;">
                                <p style="margin-bottom: 6px;">Order <strong>#${orderId}</strong> has been cancelled.</p>
                                <p style="margin: 0; color: var(--text-muted); font-size: 12.5px;">Cancelled by: <strong>${escapeHtmlAdmin(result.value.cancelled_by || 'Admin')}</strong></p>
                            </div>
                        `,
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    if (fromModal) {
                        closeOrderDetailsModal();
                    }
                    if (typeof loadTransactionsReport === 'function') {
                        loadTransactionsReport();
                    }
                }
            });
        }

        function closeOrderDetailsModal() {
            document.getElementById('admin-order-details-modal').style.display = 'none';
        }

        function printOrderReceipt(orderId) {
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/admin$/, '');
            const url = rootPath + '/print/order/' + orderId;
            window.open(url, '_blank', 'width=450,height=600,menubar=no,toolbar=no,location=no');
        }

        function deleteCurrentModalTransaction() {
            if (currentAdminViewOrderId) {
                deleteTransaction(currentAdminViewOrderId, true);
            }
        }

        function deleteTransaction(orderId, fromModal = false) {
            if (!isSuperAdmin) {
                Swal.fire({
                    title: 'Access Denied',
                    text: 'Only Super Admin can delete transactions.',
                    icon: 'error',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            Swal.fire({
                title: 'Delete Transaction #' + orderId + '?',
                html: `
                    <div style="text-align: left; font-size: 13.5px; line-height: 1.6; color: var(--text-color);">
                        <p style="margin-bottom: 8px; color: #ef4444; font-weight: 700;">⚠️ This action is permanent and cannot be undone!</p>
                        <p style="margin-bottom: 6px;">Once deleted, the following changes take effect:</p>
                        <ul style="margin: 0 0 12px 20px; color: var(--text-muted); font-size: 13px;">
                            <li><strong>Bill & Order</strong>: Completely removed from the database.</li>
                            <li><strong>KOT Tickets</strong>: All associated kitchen tickets and items are cleared.</li>
                            <li><strong>Cashier Shift Total</strong>: The amount is automatically deducted from active cash drawer collection totals.</li>
                            <li><strong>Sales & Tax Reports</strong>: Transaction amount and VAT/GST are subtracted immediately.</li>
                            <li><strong>Inventory Stock</strong>: Deducted recipe ingredients are automatically restored back to stock.</li>
                            <li><strong>Dining Table</strong>: If occupied or in billing, table is freed to Available.</li>
                        </ul>
                        <p style="margin: 0; font-size: 12.5px; color: var(--text-muted);">Are you sure you want to proceed?</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Delete Transaction',
                cancelButtonText: 'Cancel',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                    const rootPath = basePath.replace(/\/admin$/, '');
                    return fetch(rootPath + '/admin/transactions/delete/' + orderId, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.error || 'Failed to delete transaction');
                        }
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Delete failed: ${err.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    if (Array.isArray(currentTransactionsData)) {
                        currentTransactionsData = currentTransactionsData.filter(t => t.order_id != orderId);
                        renderTransactionsTable();
                    }

                    Swal.fire({
                        title: 'Deleted Successfully!',
                        text: result.value.message || 'The transaction has been removed.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    if (fromModal) {
                        closeOrderDetailsModal();
                    }
                    if (typeof loadTransactionsReport === 'function') {
                        loadTransactionsReport();
                    }
                }
            });
        }

        function resetTransactionsToShift() {
            const win = window.getShopShiftWindow('current');
            const sDate = document.getElementById('trans-start-date');
            const sTime = document.getElementById('trans-start-time');
            const eDate = document.getElementById('trans-end-date');
            const eTime = document.getElementById('trans-end-time');
            if (sDate) sDate.value = win.startDate;
            if (sTime) sTime.value = win.startTime;
            if (eDate) eDate.value = win.endDate;
            if (eTime) eTime.value = win.endTime;
            loadTransactionsReport();
        }

        function loadTransactionsReport() {
            const win = window.getShopShiftWindow('current');
            let startDate = document.getElementById('trans-start-date').value;
            let endDate = document.getElementById('trans-end-date').value;
            let startTime = document.getElementById('trans-start-time')?.value || '';
            let endTime = document.getElementById('trans-end-time')?.value || '';

            if (!startDate || !endDate) {
                startDate = win.startDate;
                endDate = win.endDate;
                startTime = win.startTime;
                endTime = win.endTime;
                document.getElementById('trans-start-date').value = startDate;
                document.getElementById('trans-end-date').value = endDate;
                if (document.getElementById('trans-start-time')) document.getElementById('trans-start-time').value = startTime;
                if (document.getElementById('trans-end-time')) document.getElementById('trans-end-time').value = endTime;
            }
            if (!startTime) startTime = '00:00';
            if (!endTime) endTime = '23:59';

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            fetch(basePath + '/reports/transactions?startDate=' + encodeURIComponent(startDate) + '&endDate=' + encodeURIComponent(endDate) + '&startTime=' + encodeURIComponent(startTime) + '&endTime=' + encodeURIComponent(endTime) + '&_=' + Date.now(), {
                cache: 'no-store'
            })
                .then(res => res.json())
                .then(res => {
                    if(res.status === 'success') {
                        currentTransactionsData = res.data;
                        renderTransactionsTable();
                    }
                })
                .catch(err => console.error(err));
        }

        function exportTransactionsToExcel() {
            const rows = getFilteredTransactionsData();
            if (!rows || rows.length === 0) {
                Swal.fire({
                    title: 'No Data',
                    text: 'No transactions found to export for the selected filter.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const dec = window.PRICE_DECIMALS || 3;
            const startDate = document.getElementById('trans-start-date')?.value || '';
            const startTime = document.getElementById('trans-start-time')?.value || '00:00';
            const endDate = document.getElementById('trans-end-date')?.value || '';
            const endTime = document.getElementById('trans-end-time')?.value || '23:59';
            const tabLabel = getTransCategoryLabel(currentTransCat);
            const totalSum = rows.reduce((acc, r) => acc + parseFloat(r.total || 0), 0);

            const wsData = [
                ['ALL TRANSACTIONS REPORT - ' + tabLabel.toUpperCase()],
                ['Period:', (startDate ? startDate + ' ' + startTime : '-') + ' to ' + (endDate ? endDate + ' ' + endTime : '-')],
                ['Generated At:', new Date().toLocaleString()],
                ['Total Transactions:', rows.length, 'Total Amount (' + cur + '):', totalSum.toFixed(dec)],
                [],
                ['Order ID', 'Date & Time', 'Type', 'Category', 'Details', 'Status', 'Payment Method', 'Cash (' + cur + ')', 'Card (' + cur + ')', 'QR (' + cur + ')', 'Online (' + cur + ')', 'Total Amount (' + cur + ')']
            ];

            rows.forEach(r => {
                const st = (r.status || '').toLowerCase();
                const isCancelled = r.is_cancelled || st === 'cancelled';
                let detailsText = r.details || '';
                if (isCancelled && r.cancellation_reason) {
                    detailsText += ' [Cancelled: ' + r.cancellation_reason + ']';
                }
                wsData.push([
                    '#' + r.order_id,
                    r.created_at || '',
                    (r.order_type || '').replace('_', ' ').toUpperCase(),
                    (r.category || '').replace('_', ' ').toUpperCase(),
                    detailsText,
                    isCancelled ? 'CANCELLED' : (r.status || 'Unknown'),
                    r.payment_method || 'Pending',
                    parseFloat(r.cash_amount || 0).toFixed(dec),
                    parseFloat(r.card_amount || 0).toFixed(dec),
                    parseFloat(r.qr_amount || 0).toFixed(dec),
                    parseFloat(r.online_amount || 0).toFixed(dec),
                    parseFloat(r.total || 0).toFixed(dec)
                ]);
            });

            wsData.push([]);
            wsData.push(['TOTAL', '', '', '', '', rows.length + ' orders', '', '', '', '', '', totalSum.toFixed(dec)]);

            const safeTab = currentTransCat.replace(/[^a-z0-9_-]/gi, '_');
            const baseFilename = `All_Transactions_${safeTab}_${startDate || 'all'}_to_${endDate || 'all'}`;

            if (typeof XLSX !== 'undefined') {
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet(wsData);
                ws['!cols'] = [
                    { wch: 12 }, { wch: 20 }, { wch: 14 }, { wch: 15 },
                    { wch: 36 }, { wch: 14 }, { wch: 16 },
                    { wch: 12 }, { wch: 12 }, { wch: 12 }, { wch: 12 }, { wch: 16 }
                ];
                XLSX.utils.book_append_sheet(wb, ws, 'All_Transactions');
                XLSX.writeFile(wb, baseFilename + '.xlsx');
            } else {
                const csv = wsData.map(row => row.map(cell => '"' + String(cell ?? '').replace(/"/g, '""') + '"').join(',')).join('\n');
                const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = baseFilename + '.csv';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }
        }

        function exportTransactionsToPDF() {
            const rows = getFilteredTransactionsData();
            if (!rows || rows.length === 0) {
                Swal.fire({
                    title: 'No Data',
                    text: 'No transactions found to generate PDF for the selected filter.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const dec = window.PRICE_DECIMALS || 3;
            const restaurantName = <?= json_encode($settings['restaurant_name'] ?? 'Restaurant') ?>;
            const startDate = document.getElementById('trans-start-date')?.value || '-';
            const startTime = document.getElementById('trans-start-time')?.value || '00:00';
            const endDate = document.getElementById('trans-end-date')?.value || '-';
            const endTime = document.getElementById('trans-end-time')?.value || '23:59';
            const tabLabel = getTransCategoryLabel(currentTransCat);
            const totalSum = rows.reduce((acc, r) => acc + parseFloat(r.total || 0), 0);

            const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

            let tableRowsHtml = '';
            rows.forEach(r => {
                const st = (r.status || '').toLowerCase();
                const isCancelled = r.is_cancelled || st === 'cancelled';
                let detailsText = esc(r.details || '');
                if (isCancelled && r.cancellation_reason) {
                    detailsText += `<div style="color:#dc2626;font-size:10px;margin-top:2px;">Cancelled: ${esc(r.cancellation_reason)}</div>`;
                }
                const amtText = isCancelled
                    ? `<span style="text-decoration:line-through;color:#dc2626;margin-right:4px;">${parseFloat(r.original_total || 0).toFixed(dec)}</span> 0.000`
                    : parseFloat(r.total || 0).toFixed(dec);

                tableRowsHtml += `
                    <tr>
                        <td>#${esc(r.order_id)}</td>
                        <td>${esc(r.created_at)}</td>
                        <td>${esc((r.order_type || '').replace('_', ' ').toUpperCase())}</td>
                        <td>${detailsText}</td>
                        <td>${esc(isCancelled ? 'CANCELLED' : (r.status || 'Unknown'))}</td>
                        <td>${esc(r.payment_method || 'Pending')}</td>
                        <td style="text-align:right;font-weight:700;">${amtText} ${esc(cur)}</td>
                    </tr>
                `;
            });

            const printWin = window.open('', '_blank', 'width=1050,height=800');
            if (!printWin) {
                Swal.fire({ icon: 'error', title: 'Popup Blocked', text: 'Please allow popups to generate the PDF report.' });
                return;
            }
            printWin.document.write(`<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Transactions Report - ${esc(tabLabel)}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 24px; font-size: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #111827; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { margin: 0 0 4px 0; font-size: 20px; }
        .header p { margin: 2px 0; color: #4b5563; font-size: 12px; }
        .summary { display: flex; gap: 20px; margin-bottom: 16px; background: #f3f4f6; padding: 10px 14px; border-radius: 6px; }
        .summary div strong { display: block; font-size: 15px; color: #111827; }
        .summary div span { font-size: 11px; color: #4b5563; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #1f2937; color: #ffffff; font-size: 11px; text-transform: uppercase; }
        tr:nth-child(even) { background: #f9fafb; }
        tfoot td { font-weight: 800; background: #e5e7eb; font-size: 13px; }
        @media print {
            body { margin: 10mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>${esc(restaurantName)} — All Transactions Report</h1>
            <p><strong>Filter:</strong> ${esc(tabLabel)} &nbsp;|&nbsp; <strong>Period:</strong> ${esc(startDate)} ${esc(startTime)} to ${esc(endDate)} ${esc(endTime)}</p>
        </div>
        <div style="text-align:right;">
            <p><strong>Generated:</strong> ${esc(new Date().toLocaleString())}</p>
            <button class="no-print" onclick="window.print()" style="margin-top:6px;padding:6px 14px;background:#2563eb;color:#fff;border:none;border-radius:5px;cursor:pointer;font-weight:700;">Print / Save as PDF</button>
        </div>
    </div>
    <div class="summary">
        <div><span>Total Transactions</span><strong>${rows.length}</strong></div>
        <div><span>Total Amount</span><strong>${totalSum.toFixed(dec)} ${esc(cur)}</strong></div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date &amp; Time</th>
                <th>Type</th>
                <th>Details</th>
                <th>Status</th>
                <th>Payment</th>
                <th style="text-align:right;">Total Amount</th>
            </tr>
        </thead>
        <tbody>${tableRowsHtml}</tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align:right;">GRAND TOTAL (${rows.length} Orders):</td>
                <td style="text-align:right;">${totalSum.toFixed(dec)} ${esc(cur)}</td>
            </tr>
        </tfoot>
    </table>
    <script>
        window.onload = function() { setTimeout(function() { window.print(); }, 250); };
    <\/script>
</body>
</html>`);
            printWin.document.close();
        }

        let taxReportsTable = null;

        function loadTaxReport() {
            const startDate = document.getElementById('tax-start-date').value;
            const endDate = document.getElementById('tax-end-date').value;
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;

            fetch(basePath + '/tax-report/json?start_date=' + startDate + '&end_date=' + endDate)
                .then(res => res.json())
                .then(data => {
                    if ($.fn.DataTable.isDataTable('#tax-report-table')) {
                        $('#tax-report-table').DataTable().destroy();
                    }

                    const tbody = document.getElementById('tax-report-table-body');
                    tbody.innerHTML = '';

                    let totalSubtotal = 0;
                    let totalTax = 0;
                    let totalDiscount = 0;
                    let totalGrand = 0;

                    if (data.success && data.report && data.report.length > 0) {
                        data.report.forEach(b => {
                            const sub = parseFloat(b.subtotal || 0);
                            const tax = parseFloat(b.tax_amount || 0);
                            const disc = parseFloat(b.discount_amount || 0);
                            const grand = parseFloat(b.grand_total || 0);

                            totalSubtotal += sub;
                            totalTax += tax;
                            totalDiscount += disc;
                            totalGrand += grand;

                            const dateStr = new Date(b.created_at).toLocaleDateString([], { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
                            const payLabel = b.payment_method === 'cash' ? '💵 Cash' : (b.payment_method === 'card' ? '💳 Card' : '📱 QR Pay');

                            tbody.innerHTML += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 12px; font-weight:600;">#INV-${b.id}</td>
                                    <td style="padding: 12px;">${dateStr}</td>
                                    <td style="padding: 12px; text-align:right;">${sub.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px; text-align:right; color:var(--accent-orange);">${tax.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px; text-align:right; color:var(--accent-red);">${disc.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:700; color:var(--accent-green);">${grand.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px;">${payLabel}</td>
                                    <td style="padding: 12px;">${b.cashier_name || 'System / Auto'}</td>
                                </tr>
                            `;
                        });
                    }

                    // Populate summary footer fields
                    document.getElementById('tax-total-subtotal').innerText = totalSubtotal.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('tax-total-tax').innerText = totalTax.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('tax-total-discount').innerText = totalDiscount.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('tax-total-grand').innerText = totalGrand.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;

                    // Initialize DataTable
                    taxReportsTable = $('#tax-report-table').DataTable({
                        destroy: true,
                        dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                        pageLength: 10,
                        lengthChange: true,
                        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                        language: {
                            search: "🔍 Search:",
                            lengthMenu: "Show _MENU_ entries",
                            emptyTable: "No tax records found for the selected date range"
                        }
                    });
                })
                .catch(err => console.error('Error fetching tax report:', err));
        }

        function exportTaxReportToExcel() {
            if (!taxReportsTable) return;

            let csvContent = "";
            
            // Add Header Row
            csvContent += '"Invoice ID","Date & Time","Subtotal","VAT/Tax Amt","Discount Amt","Grand Total","Payment Method","Cashier"\n';

            // Get all filtered data from DataTable (across all pages)
            const data = taxReportsTable.rows({ search: 'applied' }).data();

            // Loop through each row
            data.each(function(row) {
                const cleanRow = Array.from(row).map(cell => {
                    const temp = document.createElement("div");
                    temp.innerHTML = cell;
                    let text = temp.innerText.trim().replace(/(\r\n|\n|\r)/gm, " ");
                    text = text.replace(/"/g, '""');
                    return `"${text}"`;
                }).join(",");
                csvContent += cleanRow + "\n";
            });

            // Add totals row at the bottom
            const subtotalText = document.getElementById('tax-total-subtotal').innerText.trim().replace(/"/g, '""');
            const taxText = document.getElementById('tax-total-tax').innerText.trim().replace(/"/g, '""');
            const discountText = document.getElementById('tax-total-discount').innerText.trim().replace(/"/g, '""');
            const grandText = document.getElementById('tax-total-grand').innerText.trim().replace(/"/g, '""');
            
            csvContent += `\n"Total Summary","","${subtotalText}","${taxText}","${discountText}","${grandText}","",""\n`;

            // Set filename based on filter dates
            const start = document.getElementById('tax-start-date').value || 'report';
            const end = document.getElementById('tax-end-date').value || 'report';
            const filename = `VAT_Tax_Report_${start}_to_${end}.csv`;

            const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            if (link.download !== undefined) {
                const url = URL.createObjectURL(blob);
                link.setAttribute("href", url);
                link.setAttribute("download", filename);
                link.style.visibility = "hidden";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }

        // ==========================================
        // MEAL PACKS & COMBOS MANAGEMENT (ADMIN)
        // ==========================================
        let adminCategoriesList = <?= json_encode(array_values(array_map(function($c) {
            return ['id' => (int)$c['id'], 'name' => $c['name']];
        }, $categories))) ?>;

        let adminProductsList = <?= json_encode(array_values(array_map(function($p) {
            return [
                'id' => (int)$p['id'],
                'category_id' => (int)$p['category_id'],
                'name' => $p['name'],
                'is_available' => (int)($p['is_available'] ?? 1)
            ];
        }, array_filter($products ?? [], function($p) {
            return empty($p['is_pack']);
        })))) ?>;

        let adminCurrentPacks = [];

        function loadPacksAdmin() {
            const tbody = document.getElementById('admin-packs-table-body');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">⏳ Loading meal packs...</td></tr>';
            }

            fetch('/admin/packs', { cache: 'no-store' })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success' && Array.isArray(res.data)) {
                        adminCurrentPacks = res.data;
                        renderPacksTable(res.data);
                    } else {
                        if (tbody) tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 25px; color: var(--accent-red);">Failed to load packs: ${escapeHtml(res.message || 'Unknown error')}</td></tr>`;
                    }
                })
                .catch(err => {
                    if (tbody) tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 25px; color: var(--accent-red);">Error loading packs: ${escapeHtml(err.message)}</td></tr>`;
                });
        }

        function renderPacksTable(packs) {
            const tbody = document.getElementById('admin-packs-table-body');
            if (!tbody) return;

            if (packs.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <div style="font-size: 32px; margin-bottom: 8px;">🍱</div>
                            <div style="font-weight: 700; font-size: 15px; color: var(--text-color);">No Meal Packs Created Yet</div>
                            <div style="font-size: 13px; margin-top: 4px;">Click the <strong>➕ Create New Pack</strong> button above to add your first combo meal pack!</div>
                        </td>
                    </tr>
                `;
                return;
            }

            const dec = window.PRICE_DECIMALS || 3;
            let html = '';

            packs.forEach((p, idx) => {
                const imgHtml = p.image_url 
                    ? `<img src="/${p.image_url.replace(/^\/+/, '')}" style="width: 46px; height: 46px; border-radius: 8px; object-fit: cover; border: 1px solid var(--card-border);">`
                    : `<div style="width: 46px; height: 46px; border-radius: 8px; background: rgba(99,102,241,0.1); color: #818cf8; display: flex; align-items: center; justify-content: center; font-size: 20px;">🍱</div>`;

                let slotsBadges = '';
                if (Array.isArray(p.slots) && p.slots.length > 0) {
                    slotsBadges = p.slots.map(s => {
                        const label = escapeHtml(s.slot_name || s.category_name);
                        let itemNote = '';
                        if (Array.isArray(s.allowed_product_ids) && s.allowed_product_ids.length > 0) {
                            const names = s.allowed_product_ids.map(pid => {
                                const prod = adminProductsList.find(pr => pr.id == pid);
                                return prod ? prod.name : ('#' + pid);
                            });
                            itemNote = ` <span style="opacity:0.85; font-size:11px;">(${escapeHtml(names.join(', '))})</span>`;
                        }
                        return `<span class="badge" style="background: rgba(99, 102, 241, 0.12); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.25); font-size: 12px; margin: 2px 4px 2px 0; padding: 4px 8px; display: inline-flex; align-items: center; gap: 4px;">
                            <strong>${s.quantity}x</strong> ${label}${itemNote}
                        </span>`;
                    }).join('');
                } else {
                    slotsBadges = '<span style="color: var(--text-muted); font-size: 12px; font-style: italic;">No categories assigned</span>';
                }

                const isAvail = p.is_available == 1;
                const statusBadge = isAvail
                    ? `<span onclick="togglePackStatus(${p.id})" style="cursor: pointer; background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); font-weight: 700; font-size: 11px; padding: 4px 10px; border-radius: 20px;" title="Click to disable">● Active</span>`
                    : `<span onclick="togglePackStatus(${p.id})" style="cursor: pointer; background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); font-weight: 700; font-size: 11px; padding: 4px 10px; border-radius: 20px;" title="Click to enable">○ Inactive</span>`;

                html += `
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                        <td style="padding: 12px 10px; font-weight: 600; color: var(--text-muted);">${idx + 1}</td>
                        <td style="padding: 12px 10px;">${imgHtml}</td>
                        <td style="padding: 12px 10px;">
                            <div style="font-weight: 800; font-size: 14px; color: var(--text-color);">${escapeHtml(p.name)}</div>
                            ${p.description ? `<div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">${escapeHtml(p.description)}</div>` : ''}
                        </td>
                        <td style="padding: 12px 10px; font-weight: 800; font-size: 15px; color: var(--accent-green);">
                            ${parseFloat(p.price || 0).toFixed(dec)} <span style="font-size: 11px; color: var(--text-muted);">${_cur}</span>
                        </td>
                        <td style="padding: 12px 10px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 4px;">${slotsBadges}</div>
                        </td>
                        <td style="padding: 12px 10px;">${statusBadge}</td>
                        <td style="padding: 12px 10px; text-align: center;">
                            <button type="button" onclick="openEditPackModal(${p.id})" style="background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.3); color: #818cf8; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; margin-right: 5px;" title="Edit Pack">
                                ✏️ Edit
                            </button>
                            <button type="button" onclick="deletePackAdmin(${p.id}, '${escapeHtml(p.name).replace(/'/g, "\\'")}')" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;" title="Delete Pack">
                                🗑️
                            </button>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function openCreatePackModal() {
            document.getElementById('admin-pack-modal-title').textContent = '🍱 Create Meal Pack';
            document.getElementById('pack-form-id').value = '';
            document.getElementById('pack-form-name').value = '';
            document.getElementById('pack-form-price').value = '';
            document.getElementById('pack-form-desc').value = '';
            document.getElementById('pack-form-image').value = '';
            document.getElementById('pack-form-existing-image').value = '';
            document.getElementById('pack-form-image-preview').style.display = 'none';
            document.getElementById('pack-form-available').checked = true;

            const container = document.getElementById('pack-slots-container');
            container.innerHTML = '';
            // Add 1 default slot row
            addPackSlotRow();

            document.getElementById('admin-pack-modal').style.display = 'flex';
        }

        function openEditPackModal(packId) {
            const pack = adminCurrentPacks.find(p => p.id == packId);
            if (!pack) return;

            document.getElementById('admin-pack-modal-title').textContent = '🍱 Edit Meal Pack';
            document.getElementById('pack-form-id').value = pack.id;
            document.getElementById('pack-form-name').value = pack.name || '';
            document.getElementById('pack-form-price').value = parseFloat(pack.price || 0);
            document.getElementById('pack-form-desc').value = pack.description || '';
            document.getElementById('pack-form-image').value = '';
            document.getElementById('pack-form-existing-image').value = pack.image_url || '';
            document.getElementById('pack-form-available').checked = pack.is_available == 1;

            if (pack.image_url) {
                document.getElementById('pack-form-image-img').src = '/' + pack.image_url.replace(/^\/+/, '');
                document.getElementById('pack-form-image-preview').style.display = 'block';
            } else {
                document.getElementById('pack-form-image-preview').style.display = 'none';
            }

            const container = document.getElementById('pack-slots-container');
            container.innerHTML = '';

            if (Array.isArray(pack.slots) && pack.slots.length > 0) {
                pack.slots.forEach(s => addPackSlotRow(s));
            } else {
                addPackSlotRow();
            }

            document.getElementById('admin-pack-modal').style.display = 'flex';
        }

        function closePackModal() {
            document.getElementById('admin-pack-modal').style.display = 'none';
        }

        function addPackSlotRow(slotData = null) {
            const container = document.getElementById('pack-slots-container');
            if (!container) return;

            const selectedCatId = slotData ? slotData.category_id : '';
            const qty = slotData ? (slotData.quantity || 1) : 1;
            const slotName = slotData ? (slotData.slot_name || '') : '';
            const allowedIds = (slotData && Array.isArray(slotData.allowed_product_ids)) ? slotData.allowed_product_ids.map(Number) : [];

            let catOptions = '<option value="">-- Select Category --</option>';
            adminCategoriesList.forEach(c => {
                if (c.name.toLowerCase() === 'packs' || c.name.toLowerCase() === 'meal packs') return;
                const sel = String(c.id) === String(selectedCatId) ? 'selected' : '';
                catOptions += `<option value="${c.id}" ${sel}>${escapeHtml(c.name)}</option>`;
            });

            const rowId = 'slot-row-' + Math.random().toString(36).substr(2, 9);
            const rowDiv = document.createElement('div');
            rowDiv.id = rowId;
            rowDiv.className = 'pack-slot-row';
            rowDiv.style = "background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); border-radius: 10px; padding: 10px 14px;";

            rowDiv.innerHTML = `
                <div style="display: grid; grid-template-columns: 2fr 1fr 2fr 36px; gap: 10px; align-items: center;">
                    <div>
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">CATEGORY</label>
                        <select class="form-input pack-slot-cat" style="padding: 7px 10px; font-size: 13px;" onchange="renderPackSlotProducts('${rowId}', this.value, [])" required>
                            ${catOptions}
                        </select>
                    </div>
                    <div>
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">QUANTITY</label>
                        <input type="number" min="1" max="20" value="${qty}" class="form-input pack-slot-qty" style="padding: 7px 10px; font-size: 13px;" required>
                    </div>
                    <div>
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 4px;">SLOT TITLE / INSTRUCTION</label>
                        <input type="text" value="${escapeHtml(slotName)}" placeholder="e.g. Choose 1 Burger" class="form-input pack-slot-name" style="padding: 7px 10px; font-size: 13px;">
                    </div>
                    <div style="display: flex; align-items: flex-end; padding-top: 18px;">
                        <button type="button" onclick="document.getElementById('${rowId}').remove()" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; width: 32px; height: 32px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Remove this category slot">
                            🗑️
                        </button>
                    </div>
                </div>
                <div class="pack-slot-products-wrap" style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.08); display: none;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; flex-wrap: wrap; gap: 6px;">
                        <span style="font-size: 11px; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Allowed Items (leave all checked to allow entire category)</span>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" onclick="togglePackSlotProducts('${rowId}', true)" style="background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); color: #10b981; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 5px; cursor: pointer;">Select All</button>
                            <button type="button" onclick="togglePackSlotProducts('${rowId}', false)" style="background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: #ef4444; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 5px; cursor: pointer;">Clear</button>
                        </div>
                    </div>
                    <div class="pack-slot-products-list" style="display: flex; flex-wrap: wrap; gap: 8px;"></div>
                </div>
            `;

            container.appendChild(rowDiv);
            if (selectedCatId) {
                renderPackSlotProducts(rowId, selectedCatId, allowedIds);
            }
        }

        function renderPackSlotProducts(rowId, catId, selectedIds) {
            const row = document.getElementById(rowId);
            if (!row) return;
            const wrap = row.querySelector('.pack-slot-products-wrap');
            const list = row.querySelector('.pack-slot-products-list');
            if (!wrap || !list) return;

            const cid = parseInt(catId || 0, 10);
            if (!cid) {
                wrap.style.display = 'none';
                list.innerHTML = '';
                return;
            }

            const prods = adminProductsList.filter(p => p.category_id === cid);
            if (prods.length === 0) {
                wrap.style.display = 'block';
                list.innerHTML = '<span style="font-size: 12px; color: var(--text-muted); font-style: italic;">No items found in this category.</span>';
                return;
            }

            const hasFilter = Array.isArray(selectedIds) && selectedIds.length > 0;
            wrap.style.display = 'block';
            list.innerHTML = prods.map(p => {
                const checked = !hasFilter || selectedIds.includes(p.id) ? 'checked' : '';
                return `
                    <label style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 8px; border: 1px solid var(--card-border); background: rgba(255,255,255,0.03); font-size: 12px; cursor: pointer;">
                        <input type="checkbox" class="pack-slot-prod-cb" value="${p.id}" ${checked} style="accent-color: #6366f1; cursor: pointer;">
                        <span>${escapeHtml(p.name)}</span>
                    </label>
                `;
            }).join('');
        }

        function togglePackSlotProducts(rowId, checkAll) {
            const row = document.getElementById(rowId);
            if (!row) return;
            row.querySelectorAll('.pack-slot-prod-cb').forEach(cb => { cb.checked = !!checkAll; });
        }

        function savePackAdmin(e) {
            e.preventDefault();
            const form = document.getElementById('admin-pack-form');
            const submitBtn = document.getElementById('btn-save-pack');

            // Gather slots
            const slotRows = document.querySelectorAll('.pack-slot-row');
            if (slotRows.length === 0) {
                Swal.fire('Category Slot Required', 'Please add at least one category slot for this pack (e.g. 1 Burger).', 'warning');
                return;
            }

            const slots = [];
            for (let row of slotRows) {
                const catSelect = row.querySelector('.pack-slot-cat');
                const qtyInput = row.querySelector('.pack-slot-qty');
                const nameInput = row.querySelector('.pack-slot-name');

                const catId = catSelect ? parseInt(catSelect.value) : 0;
                const qty = qtyInput ? parseInt(qtyInput.value) : 1;
                const slotName = nameInput ? nameInput.value.trim() : '';

                if (!catId) {
                    Swal.fire('Missing Category', 'Please select a valid category for all slots.', 'warning');
                    if (catSelect) catSelect.focus();
                    return;
                }

                const allCbs = Array.from(row.querySelectorAll('.pack-slot-prod-cb'));
                const checkedIds = allCbs.filter(cb => cb.checked).map(cb => parseInt(cb.value, 10)).filter(v => v > 0);
                // Empty array means allow all items in category (if all checked or none checked)
                const allowedIds = (allCbs.length > 0 && checkedIds.length > 0 && checkedIds.length < allCbs.length) ? checkedIds : [];

                slots.push({
                    category_id: catId,
                    quantity: qty,
                    slot_name: slotName,
                    allowed_product_ids: allowedIds
                });
            }

            document.getElementById('pack-form-slots-json').value = JSON.stringify(slots);

            const formData = new FormData(form);

            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving Pack...';

            fetch('/admin/packs/save', {
                method: 'POST',
                body: formData
            })
                .then(r => r.json())
                .then(res => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Save Meal Pack';

                    if (res.status === 'success') {
                        closePackModal();
                        Swal.fire({
                            title: 'Saved!',
                            text: res.message || 'Meal pack saved successfully.',
                            icon: 'success',
                            timer: 1600,
                            showConfirmButton: false
                        });
                        loadPacksAdmin();
                    } else {
                        Swal.fire('Error', res.message || 'Failed to save meal pack.', 'error');
                    }
                })
                .catch(err => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Save Meal Pack';
                    Swal.fire('Error', 'Network or server error: ' + err.message, 'error');
                });
        }

        function togglePackStatus(id) {
            fetch(`/admin/packs/toggle/${id}`, { method: 'POST' })
                .then(r => r.json())
                .then(res => {
                    if (res.status === 'success') {
                        loadPacksAdmin();
                    } else {
                        Swal.fire('Error', 'Failed to update pack status.', 'error');
                    }
                })
                .catch(err => Swal.fire('Error', err.message, 'error'));
        }

        function deletePackAdmin(id, name) {
            Swal.fire({
                title: 'Delete Pack?',
                text: `Are you sure you want to permanently delete "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, delete it'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`/admin/packs/delete/${id}`, { method: 'POST' })
                        .then(r => r.json())
                        .then(res => {
                            if (res.status === 'success') {
                                Swal.fire({
                                    title: 'Deleted',
                                    text: 'Pack has been deleted.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                loadPacksAdmin();
                            } else {
                                Swal.fire('Error', res.message || 'Failed to delete pack.', 'error');
                            }
                        })
                        .catch(err => Swal.fire('Error', err.message, 'error'));
                }
            });
        }

        // ==========================================
        // TOTAL COLLECTION REPORT (SHIFT & STREAM WISE)
        // ==========================================
        let adminCurrentCollectionData = null;

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
        window.escapeHtml = escapeHtml;

        function setAdminShiftPreset(preset) {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const formatDate = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;

            let fromDateStr = '';
            let toDateStr = '';
            let fromTimeStr = (window.SHOP_SHIFT && window.SHOP_SHIFT.start_time) || '15:00';
            let toTimeStr = (window.SHOP_SHIFT && window.SHOP_SHIFT.end_time) || '04:00';

            if (preset === 'current' || preset === 'yesterday_shift') {
                const win = window.getShopShiftWindow(preset === 'yesterday_shift' ? 'yesterday_shift' : 'today');
                fromDateStr = win.startDate;
                toDateStr = win.endDate;
                fromTimeStr = win.startTime;
                toTimeStr = win.endTime;
            } else if (preset === 'today') {
                fromDateStr = formatDate(now);
                toDateStr = formatDate(now);
                fromTimeStr = '00:00';
                toTimeStr = '23:59';
            } else if (preset === 'yesterday') {
                const y = new Date(now);
                y.setDate(y.getDate() - 1);
                fromDateStr = formatDate(y);
                toDateStr = formatDate(y);
                fromTimeStr = '00:00';
                toTimeStr = '23:59';
            }

            const fromDateEl = document.getElementById('admin-tc-from-date');
            const toDateEl = document.getElementById('admin-tc-to-date');
            const fromTimeEl = document.getElementById('admin-tc-from-time');
            const toTimeEl = document.getElementById('admin-tc-to-time');

            if (fromDateEl) fromDateEl.value = fromDateStr;
            if (toDateEl) toDateEl.value = toDateStr;
            if (fromTimeEl) fromTimeEl.value = fromTimeStr;
            if (toTimeEl) toTimeEl.value = toTimeStr;

            document.querySelectorAll('.btn-shift-preset').forEach(b => {
                b.classList.remove('active');
                b.style.borderColor = 'var(--card-border)';
                b.style.background = 'transparent';
                b.style.color = 'var(--text-muted)';
            });
            const activePresetBtn = document.getElementById('btn-preset-' + preset.replace('_', '-'));
            if (activePresetBtn) {
                activePresetBtn.classList.add('active');
                activePresetBtn.style.borderColor = 'rgba(99,102,241,0.4)';
                activePresetBtn.style.background = 'rgba(99,102,241,0.15)';
                activePresetBtn.style.color = '#818cf8';
            }

            loadTotalCollectionReport();
        }

        function loadTotalCollectionReport() {
            const fromDateEl = document.getElementById('admin-tc-from-date');
            const toDateEl = document.getElementById('admin-tc-to-date');
            const fromTimeEl = document.getElementById('admin-tc-from-time');
            const toTimeEl = document.getElementById('admin-tc-to-time');
            const cashierEl = document.getElementById('admin-tc-cashier');

            if (!fromDateEl || !toDateEl) return;

            if (!fromDateEl.value || !toDateEl.value) {
                setAdminShiftPreset('current');
                return;
            }

            const fromDateTime = fromDateEl.value + ' ' + (fromTimeEl.value ? fromTimeEl.value + ':00' : '00:00:00');
            const toDateTime = toDateEl.value + ' ' + (toTimeEl.value ? toTimeEl.value + ':59' : '23:59:59');
            const cashierId = cashierEl ? cashierEl.value : 'all';

            const container = document.getElementById('admin-tc-categories-container');
            if (container) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <div style="font-size: 22px; margin-bottom: 8px;">⏳</div>
                        <div>Loading shift collection data...</div>
                    </div>`;
            }

            const badge = document.getElementById('admin-tc-period-badge');
            if (badge) {
                badge.textContent = `📅 ${fromDateTime} ➔ ${toDateTime}`;
            }

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const url = `${basePath}/reports/total-collection?startDateTime=${encodeURIComponent(fromDateTime)}&endDateTime=${encodeURIComponent(toDateTime)}&cashierId=${encodeURIComponent(cashierId)}&_=${Date.now()}`;

            fetch(url, {
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(r => {
                    if (!r.ok) {
                        throw new Error(`Server returned HTTP ${r.status} (${r.statusText})`);
                    }
                    return r.json();
                })
                .then(res => {
                    if (res.status === 'success' && res.data) {
                        adminCurrentCollectionData = res.data;
                        renderAdminTotalCollectionReport(res.data);
                    } else {
                        if (container) {
                            container.innerHTML = `<div style="text-align: center; padding: 30px; color: var(--accent-red);">Failed to load collection data: ${res.message || 'Unknown error'}</div>`;
                        }
                    }
                })
                .catch(err => {
                    console.error('Total Collection fetch error:', err);
                    if (container) {
                        container.innerHTML = `<div style="text-align: center; padding: 30px; color: var(--accent-red);">Error loading collection data: ${escapeHtml(err.message || 'Please try again')}.</div>`;
                    }
                });
        }

        function renderAdminTotalCollectionReport(data) {
            const dec = window.PRICE_DECIMALS || 3;
            const sum = data.summary || {};
            const cats = data.categories || {};

            // Update KPI Cards
            document.getElementById('admin-tc-cash-total').textContent = (sum.cash_total || 0).toFixed(dec);
            const adminCashDeduction = parseFloat(sum.cash_to_petty_cash || 0);
            document.getElementById('admin-tc-cash-count').textContent = adminCashDeduction > 0
                ? `${cats.cash ? cats.cash.count : 0} txns (Gross: ${(sum.cash_gross_total || 0).toFixed(dec)} − Petty Cash: ${adminCashDeduction.toFixed(dec)})`
                : `${cats.cash ? cats.cash.count : 0} transactions`;

            document.getElementById('admin-tc-card-total').textContent = (sum.card_total || 0).toFixed(dec);
            document.getElementById('admin-tc-card-count').textContent = `${cats.card ? cats.card.count : 0} transactions`;

            document.getElementById('admin-tc-qr-total').textContent = (sum.qr_total || 0).toFixed(dec);
            document.getElementById('admin-tc-qr-count').textContent = `${cats.qr ? cats.qr.count : 0} transactions`;

            document.getElementById('admin-tc-online-total').textContent = (sum.online_total || 0).toFixed(dec);
            let onlineOrderCount = 0;
            if (Array.isArray(cats.online_providers)) {
                onlineOrderCount = cats.online_providers.reduce((acc, p) => acc + (p.count || 0), 0);
            }
            document.getElementById('admin-tc-online-count').textContent = `${onlineOrderCount} orders (${(cats.online_providers || []).map(p => p.name).join(', ') || 'None'})`;

            document.getElementById('admin-tc-grand-total').textContent = (sum.grand_total || 0).toFixed(dec);
            document.getElementById('admin-tc-total-bills').textContent = `${sum.total_bills || 0} Total Paid Orders`;

            const container = document.getElementById('admin-tc-categories-container');
            if (!container) return;

            let html = '';

            // Zero data helpful banner
            if ((sum.total_bills || 0) === 0) {
                const startStr = data.period ? (data.period.start_formatted || data.period.start) : '';
                const endStr = data.period ? (data.period.end_formatted || data.period.end) : '';
                html += `
                    <div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); border-radius: 12px; padding: 16px 20px; display: flex; align-items: center; gap: 14px; margin-bottom: 5px;">
                        <span style="font-size: 26px;">ℹ️</span>
                        <div>
                            <div style="font-weight: 700; font-size: 14px; color: var(--text-color);">No paid transactions recorded in this shift window</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 3px;">
                                The selected period (<strong>${escapeHtml(startStr)} ➔ ${escapeHtml(endStr)}</strong>) currently has 0 settled orders. Use the quick shift buttons above or adjust the date & time filter to view other shifts.
                            </div>
                        </div>
                    </div>
                `;
            }

            // Helper to render standard category card (Cash, Card, QR)
            function buildStandardCategoryCard(catKey, catObj, icon, title, colorHex, borderHex) {
                const count = catObj ? (catObj.count || 0) : 0;
                const total = (catObj ? (catObj.total || 0) : 0).toFixed(dec);
                const items = catObj ? (catObj.items || []) : [];

                let rowsHtml = '';
                if (items.length === 0) {
                    rowsHtml = `<tr><td colspan="8" style="text-align: center; padding: 25px; color: var(--text-muted);">No ${title.toLowerCase()} recorded in this shift window.</td></tr>`;
                } else {
                    items.forEach((it, idx) => {
                        const noteHtml = it.split_note 
                            ? `<span class="badge" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); font-size: 11px;">${escapeHtml(it.split_note)}</span>`
                            : `<span style="color: var(--text-muted); font-size: 11px;">-</span>`;

                        const typeBadge = `<span class="badge" style="background: rgba(255,255,255,0.06); color: var(--text-color); font-size: 11px;">${escapeHtml(it.order_type ? it.order_type.replace('_',' ').toUpperCase() : '')}</span>`;

                        rowsHtml += `
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                                <td style="padding: 10px 12px; font-weight: 600; color: var(--text-muted);">${idx + 1}</td>
                                <td style="padding: 10px 12px; font-weight: 700; color: ${colorHex};">
                                    <a href="javascript:void(0)" onclick="viewOrderDetails(${it.order_id})" style="color: ${colorHex}; text-decoration: none;">
                                        #${escapeHtml(it.bill_number)}
                                    </a>
                                </td>
                                <td style="padding: 10px 12px; font-weight: 600; color: var(--text-color);">${escapeHtml(it.reference)}</td>
                                <td style="padding: 10px 12px;">${typeBadge}</td>
                                <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.created_at_formatted)}</td>
                                <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.cashier_name)}</td>
                                <td style="padding: 10px 12px; text-align: right; font-weight: 800; color: var(--text-color);">${parseFloat(it.amount || 0).toFixed(dec)}</td>
                                <td style="padding: 10px 12px;">${noteHtml}</td>
                            </tr>
                        `;
                    });
                }

                return `
                    <div class="panel-card" style="padding: 0; overflow: hidden; border: 1px solid ${borderHex}; border-radius: 14px; background: rgba(255,255,255,0.015);">
                        <!-- Parent Category Header -->
                        <div style="padding: 16px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--card-border);">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 24px;">${icon}</span>
                                <div>
                                    <div style="font-size: 16px; font-weight: 800; color: var(--text-color);">${title}</div>
                                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Parent Category Summary</div>
                                </div>
                                <span style="margin-left: 6px; background: ${colorHex}22; color: ${colorHex}; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid ${colorHex}44;">
                                    ${count} ${count === 1 ? 'Transaction' : 'Transactions'}
                                </span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 18px;">
                                <div style="text-align: right;">
                                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Subtotal Collection</div>
                                    <div style="font-size: 20px; font-weight: 900; color: ${colorHex};">${total} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${_cur}</span></div>
                                </div>
                                <button type="button" onclick="toggleTotalCollectionCard('${catKey}')" id="btn-toggle-${catKey}" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                    ▼ Toggle Child Table
                                </button>
                            </div>
                        </div>

                        <!-- Child Transactions Table -->
                        ${catKey === 'cash' && parseFloat(catObj?.petty_cash_deduction || 0) > 0 ? `
                        <div style="background: rgba(245,158,11,0.08); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                            <div><strong style="color:var(--text-color);">Gross Cash Sales:</strong> ${parseFloat(catObj.gross_total || 0).toFixed(dec)} ${_cur}</div>
                            <div><strong style="color:#f59e0b;">Less Transferred to Petty Cash (-):</strong> -${parseFloat(catObj.petty_cash_deduction || 0).toFixed(dec)} ${_cur}</div>
                            <div><strong style="color:#10b981;">Net Cash in Drawer (=):</strong> ${total} ${_cur}</div>
                        </div>` : ''}
                        <div id="content-${catKey}" style="overflow-x: auto; display: block;">
                            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                <thead>
                                    <tr style="background: rgba(255,255,255,0.01); border-bottom: 1px solid var(--card-border);">
                                        <th style="padding: 10px 12px; width: 40px; text-align: left;">#</th>
                                        <th style="padding: 10px 12px; text-align: left;">Bill #</th>
                                        <th style="padding: 10px 12px; text-align: left;">Order / Ref</th>
                                        <th style="padding: 10px 12px; text-align: left;">Type</th>
                                        <th style="padding: 10px 12px; text-align: left;">Date & Time</th>
                                        <th style="padding: 10px 12px; text-align: left;">Cashier</th>
                                        <th style="padding: 10px 12px; text-align: right;">Amount (${_cur})</th>
                                        <th style="padding: 10px 12px; text-align: left;">Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                </tbody>
                                <tfoot>
                                    <tr style="background: rgba(255,255,255,0.02); border-top: 2px solid ${borderHex}; font-weight: 800;">
                                        <td colspan="6" style="padding: 12px; text-align: right; color: var(--text-color); font-size: 13px;">
                                            SUBTOTAL ${title.toUpperCase()}:
                                        </td>
                                        <td style="padding: 12px; text-align: right; font-size: 15px; color: ${colorHex};">
                                            ${total} ${_cur}
                                        </td>
                                        <td style="padding: 12px; color: var(--text-muted); font-size: 12px;">${count} items</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                `;
            }

            // 1. Cash Category
            if (cats.cash) {
                html += buildStandardCategoryCard('cash', cats.cash, '💵', 'Cash Collection', '#10b981', 'rgba(16,185,129,0.25)');
            }

            // 2. Card Category
            if (cats.card) {
                html += buildStandardCategoryCard('card', cats.card, '💳', 'Card Payment Collection', '#3b82f6', 'rgba(59,130,246,0.25)');
            }

            // 3. QR Category
            if (cats.qr) {
                html += buildStandardCategoryCard('qr', cats.qr, '📱', 'QR / BenefitPay Collection', '#a855f7', 'rgba(168,85,247,0.25)');
            }

            // 4. Online Providers (Provider-Wise Parent-Child Tables)
            if (Array.isArray(cats.online_providers) && cats.online_providers.length > 0) {
                cats.online_providers.forEach((prov, pIdx) => {
                    const catKey = 'online-' + pIdx;
                    const count = prov.count || 0;
                    const total = (prov.total || 0).toFixed(dec);
                    const foodSub = (prov.food_subtotal || 0).toFixed(dec);
                    const servFee = (prov.service_fee || 0).toFixed(dec);
                    const delFee = (prov.delivery_fee || 0).toFixed(dec);
                    const discAmt = (prov.discount_amount || 0).toFixed(dec);
                    const items = prov.items || [];

                    let rowsHtml = '';
                    if (items.length === 0) {
                        rowsHtml = `<tr><td colspan="11" style="text-align: center; padding: 25px; color: var(--text-muted);">No orders recorded for ${escapeHtml(prov.name)}.</td></tr>`;
                    } else {
                        items.forEach((it, idx) => {
                            const noteHtml = it.split_note 
                                ? `<span class="badge" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); font-size: 11px;">${escapeHtml(it.split_note)}</span>`
                                : `<span style="color: var(--text-muted); font-size: 11px;">-</span>`;

                            rowsHtml += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                                    <td style="padding: 10px 12px; font-weight: 600; color: var(--text-muted);">${idx + 1}</td>
                                    <td style="padding: 10px 12px; font-weight: 700; color: #f59e0b;">
                                        <a href="javascript:void(0)" onclick="viewOrderDetails(${it.order_id})" style="color: #f59e0b; text-decoration: none;">
                                            #${escapeHtml(it.bill_number)}
                                        </a>
                                    </td>
                                    <td style="padding: 10px 12px; font-weight: 600; color: var(--text-color);">${escapeHtml(it.reference)}</td>
                                    <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.created_at_formatted)}</td>
                                    <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.cashier_name)}</td>
                                    <td style="padding: 10px 12px; text-align: right; color: var(--text-color);">${parseFloat(it.subtotal || 0).toFixed(dec)}</td>
                                    <td style="padding: 10px 12px; text-align: right; color: #60a5fa;">+${parseFloat(it.service_fee || 0).toFixed(dec)}</td>
                                    <td style="padding: 10px 12px; text-align: right; color: #fbbf24;">+${parseFloat(it.delivery_fee || 0).toFixed(dec)}</td>
                                    <td style="padding: 10px 12px; text-align: right; color: #ef4444;">-${parseFloat(it.discount_amount || 0).toFixed(dec)}</td>
                                    <td style="padding: 10px 12px; text-align: right; font-weight: 800; color: #10b981;">${parseFloat(it.amount || 0).toFixed(dec)}</td>
                                    <td style="padding: 10px 12px;">${noteHtml}</td>
                                </tr>
                            `;
                        });
                    }

                    html += `
                        <div class="panel-card" style="padding: 0; overflow: hidden; border: 1px solid rgba(245,158,11,0.3); border-radius: 14px; background: rgba(255,255,255,0.015);">
                            <!-- Parent Provider Header -->
                            <div style="padding: 16px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--card-border);">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span style="font-size: 24px;">🌐</span>
                                    <div>
                                        <div style="font-size: 16px; font-weight: 800; color: var(--text-color);">Online Platform - ${escapeHtml(prov.name)}</div>
                                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Provider Collection Stream</div>
                                    </div>
                                    <span style="margin-left: 6px; background: rgba(245,158,11,0.15); color: #f59e0b; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(245,158,11,0.3);">
                                        ${count} ${count === 1 ? 'Order' : 'Orders'}
                                    </span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 18px;">
                                    <div style="text-align: right;">
                                        <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Net Collected</div>
                                        <div style="font-size: 20px; font-weight: 900; color: #f59e0b;">${total} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${_cur}</span></div>
                                    </div>
                                    <button type="button" onclick="toggleTotalCollectionCard('${catKey}')" id="btn-toggle-${catKey}" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                        ▼ Toggle Child Table
                                    </button>
                                </div>
                            </div>

                            <!-- Provider Fee Breakdown Subheader -->
                            <div style="background: rgba(0,0,0,0.15); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                                <div><strong style="color:var(--text-color);">Food Subtotal:</strong> ${foodSub} ${_cur}</div>
                                <div><strong style="color:#60a5fa;">Service Fee (+):</strong> ${servFee} ${_cur}</div>
                                <div><strong style="color:#fbbf24;">Delivery Fee (+):</strong> ${delFee} ${_cur}</div>
                                <div><strong style="color:#ef4444;">Discount (-):</strong> ${discAmt} ${_cur}</div>
                                <div><strong style="color:#10b981;">Net Collection (=):</strong> ${total} ${_cur}</div>
                            </div>

                            <!-- Child Transactions Table -->
                            <div id="content-${catKey}" style="overflow-x: auto; display: block;">
                                <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                    <thead>
                                        <tr style="background: rgba(255,255,255,0.01); border-bottom: 1px solid var(--card-border);">
                                            <th style="padding: 10px 12px; width: 40px; text-align: left;">#</th>
                                            <th style="padding: 10px 12px; text-align: left;">Bill #</th>
                                            <th style="padding: 10px 12px; text-align: left;">Platform / Order Ref</th>
                                            <th style="padding: 10px 12px; text-align: left;">Date & Time</th>
                                            <th style="padding: 10px 12px; text-align: left;">Cashier</th>
                                            <th style="padding: 10px 12px; text-align: right;">Food Subtotal</th>
                                            <th style="padding: 10px 12px; text-align: right;">Service Fee</th>
                                            <th style="padding: 10px 12px; text-align: right;">Delivery Fee</th>
                                            <th style="padding: 10px 12px; text-align: right;">Discount</th>
                                            <th style="padding: 10px 12px; text-align: right;">Net Collected</th>
                                            <th style="padding: 10px 12px; text-align: left;">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${rowsHtml}
                                    </tbody>
                                    <tfoot>
                                        <tr style="background: rgba(255,255,255,0.02); border-top: 2px solid rgba(245,158,11,0.4); font-weight: 800;">
                                            <td colspan="5" style="padding: 12px; text-align: right; color: var(--text-color); font-size: 13px;">
                                                SUBTOTAL ONLINE (${escapeHtml(prov.name).toUpperCase()}):
                                            </td>
                                            <td style="padding: 12px; text-align: right; color: var(--text-color);">${foodSub}</td>
                                            <td style="padding: 12px; text-align: right; color: #60a5fa;">+${servFee}</td>
                                            <td style="padding: 12px; text-align: right; color: #fbbf24;">+${delFee}</td>
                                            <td style="padding: 12px; text-align: right; color: #ef4444;">-${discAmt}</td>
                                            <td style="padding: 12px; text-align: right; font-size: 15px; color: #10b981;">
                                                ${total} ${_cur}
                                            </td>
                                            <td style="padding: 12px; color: var(--text-muted); font-size: 12px;">${count} orders</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    `;
                });
            } else {
                html += `
                    <div class="panel-card" style="padding: 0; overflow: hidden; border: 1px solid rgba(245,158,11,0.25); border-radius: 14px; background: rgba(255,255,255,0.015);">
                        <div style="padding: 16px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--card-border);">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 24px;">🌐</span>
                                <div>
                                    <div style="font-size: 16px; font-weight: 800; color: var(--text-color);">Online Platform Aggregators</div>
                                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Talabat, Jahez, etc.</div>
                                </div>
                                <span style="margin-left: 6px; background: rgba(245,158,11,0.15); color: #f59e0b; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(245,158,11,0.3);">
                                    0 Orders
                                </span>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Subtotal Collection</div>
                                <div style="font-size: 20px; font-weight: 900; color: #f59e0b;">0.000 <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${_cur}</span></div>
                            </div>
                        </div>
                        <div style="padding: 25px; text-align: center; color: var(--text-muted); font-size: 13px;">
                            No online platform orders recorded in this shift window.
                        </div>
                    </div>
                `;
            }

            // 5. Split Payments Breakdown Card (if any)
            if (Array.isArray(cats.splits) && cats.splits.length > 0) {
                let splitRows = '';
                let totalSplitCash = 0;
                let totalSplitCard = 0;
                let totalSplitQr = 0;
                let totalSplitOnline = 0;
                let totalSplitGrand = 0;

                cats.splits.forEach((sp, idx) => {
                    const c = parseFloat(sp.cash_amount || 0);
                    const k = parseFloat(sp.card_amount || 0);
                    const q = parseFloat(sp.qr_amount || 0);
                    const o = parseFloat(sp.online_amount || 0);
                    const g = parseFloat(sp.grand_total || 0);

                    totalSplitCash += c;
                    totalSplitCard += k;
                    totalSplitQr += q;
                    totalSplitOnline += o;
                    totalSplitGrand += g;

                    splitRows += `
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                            <td style="padding: 10px 12px; font-weight: 600; color: var(--text-muted);">${idx + 1}</td>
                            <td style="padding: 10px 12px; font-weight: 700; color: #ec4899;">
                                <a href="javascript:void(0)" onclick="viewOrderDetails(${sp.order_id})" style="color: #ec4899; text-decoration: none;">
                                    #${escapeHtml(sp.bill_number)}
                                </a>
                            </td>
                            <td style="padding: 10px 12px; font-weight: 600;">${escapeHtml(sp.reference)}</td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(sp.created_at_formatted)}</td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(sp.cashier_name)}</td>
                            <td style="padding: 10px 12px; text-align: right; font-weight: 700;">${g.toFixed(dec)}</td>
                            <td style="padding: 10px 12px; text-align: right; color: #10b981; font-weight: 700;">${c > 0 ? c.toFixed(dec) : '-'}</td>
                            <td style="padding: 10px 12px; text-align: right; color: #3b82f6; font-weight: 700;">${k > 0 ? k.toFixed(dec) : '-'}</td>
                            <td style="padding: 10px 12px; text-align: right; color: #a855f7; font-weight: 700;">${q > 0 ? q.toFixed(dec) : '-'}</td>
                            <td style="padding: 10px 12px; text-align: right; color: #f59e0b; font-weight: 700;">${o > 0 ? o.toFixed(dec) : '-'}</td>
                        </tr>
                    `;
                });

                html += `
                    <div class="panel-card" style="padding: 0; overflow: hidden; border: 1px solid rgba(236,72,153,0.3); border-radius: 14px; background: rgba(255,255,255,0.015);">
                        <div style="padding: 16px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--card-border);">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 24px;">🔀</span>
                                <div>
                                    <div style="font-size: 16px; font-weight: 800; color: var(--text-color);">Split Payments Audit Breakdown</div>
                                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">
                                        Bills paid with multiple payment methods. Each portion has been accounted into Cash, Card, QR, and Online categories above.
                                    </div>
                                </div>
                                <span style="margin-left: 6px; background: rgba(236,72,153,0.15); color: #ec4899; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(236,72,153,0.3);">
                                    ${cats.splits.length} Split Bills
                                </span>
                            </div>
                            <div>
                                <button type="button" onclick="toggleTotalCollectionCard('splits')" id="btn-toggle-splits" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                    ▼ Toggle Split Details
                                </button>
                            </div>
                        </div>

                        <div id="content-splits" style="overflow-x: auto; display: block;">
                            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                <thead>
                                    <tr style="background: rgba(255,255,255,0.01); border-bottom: 1px solid var(--card-border);">
                                        <th style="padding: 10px 12px; width: 40px; text-align: left;">#</th>
                                        <th style="padding: 10px 12px; text-align: left;">Bill #</th>
                                        <th style="padding: 10px 12px; text-align: left;">Order / Ref</th>
                                        <th style="padding: 10px 12px; text-align: left;">Date & Time</th>
                                        <th style="padding: 10px 12px; text-align: left;">Cashier</th>
                                        <th style="padding: 10px 12px; text-align: right;">Bill Grand Total</th>
                                        <th style="padding: 10px 12px; text-align: right; color: #10b981;">💵 Cash Portion</th>
                                        <th style="padding: 10px 12px; text-align: right; color: #3b82f6;">💳 Card Portion</th>
                                        <th style="padding: 10px 12px; text-align: right; color: #a855f7;">📱 QR Portion</th>
                                        <th style="padding: 10px 12px; text-align: right; color: #f59e0b;">🌐 Online Portion</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${splitRows}
                                </tbody>
                                <tfoot>
                                    <tr style="background: rgba(255,255,255,0.02); border-top: 2px solid rgba(236,72,153,0.4); font-weight: 800;">
                                        <td colspan="5" style="padding: 12px; text-align: right; color: var(--text-color); font-size: 13px;">
                                            TOTAL SPLIT RECONCILIATION:
                                        </td>
                                        <td style="padding: 12px; text-align: right; color: var(--text-color); font-size: 14px;">${totalSplitGrand.toFixed(dec)}</td>
                                        <td style="padding: 12px; text-align: right; color: #10b981; font-size: 14px;">${totalSplitCash.toFixed(dec)}</td>
                                        <td style="padding: 12px; text-align: right; color: #3b82f6; font-size: 14px;">${totalSplitCard.toFixed(dec)}</td>
                                        <td style="padding: 12px; text-align: right; color: #a855f7; font-size: 14px;">${totalSplitQr.toFixed(dec)}</td>
                                        <td style="padding: 12px; text-align: right; color: #f59e0b; font-size: 14px;">${totalSplitOnline.toFixed(dec)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                `;
            }

            // 6. Petty Cash Transactions Area
            const pc = cats.petty_cash || { items: [], income_total: 0, expense_total: 0, net_total: 0, all_shifts_balance: 0, count: 0 };
            const pcIncome = parseFloat(pc.income_total || 0);
            const pcExpense = parseFloat(pc.expense_total || 0);
            const pcNet = parseFloat(pc.net_total || 0);
            const pcAllBal = parseFloat(pc.all_shifts_balance !== undefined ? pc.all_shifts_balance : pcNet);
            let pcRowsHtml = '';
            if (Array.isArray(pc.items) && pc.items.length > 0) {
                pc.items.forEach((it, idx) => {
                    const isInc = it.entry_type === 'income';
                    const isFromCash = it.source === 'cash_collection';
                    const badgeLbl = isFromCash ? 'FROM CASH' : (isInc ? 'INCOME' : 'EXPENSE');
                    const badgeCss = isFromCash
                        ? 'background: rgba(245,158,11,0.16); color: #f59e0b; border: 1px solid rgba(245,158,11,0.35);'
                        : (isInc ? 'background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3);' : 'background: rgba(239,68,68,0.15); color: #ef4444; border: 1px solid rgba(239,68,68,0.3);');
                    pcRowsHtml += `
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.04);">
                            <td style="padding: 10px 12px; font-weight: 600; color: var(--text-muted);">${idx + 1}</td>
                            <td style="padding: 10px 12px;">
                                <span style="padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 800; ${badgeCss}">
                                    ${badgeLbl}
                                </span>
                            </td>
                            <td style="padding: 10px 12px; font-weight: 700;">${escapeHtml(it.title)}</td>
                            <td style="padding: 10px 12px; font-weight: 600;">${escapeHtml(it.party_name || '-')}</td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.category)}</td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.entry_datetime_formatted)}</td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.user_name)}</td>
                            <td style="padding: 10px 12px; text-align: right; font-weight: 800; color: ${isInc ? '#10b981' : '#ef4444'};">
                                ${isInc ? '+' : '-'}${parseFloat(it.amount || 0).toFixed(dec)}
                            </td>
                            <td style="padding: 10px 12px; color: var(--text-muted); font-size: 12px;">${escapeHtml(it.notes || '-')}</td>
                        </tr>
                    `;
                });
            }

            html += `
                <div class="panel-card" style="padding: 0; overflow: hidden; border: 1px solid rgba(20,184,166,0.35); border-radius: 14px; background: rgba(255,255,255,0.015);">
                    <div style="padding: 16px 20px; background: rgba(255,255,255,0.02); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--card-border);">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 24px;">💵</span>
                            <div>
                                <div style="font-size: 16px; font-weight: 800; color: var(--text-color);">Petty Cash Transactions</div>
                                <div style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Petty cash income &amp; expenses booked in this shift window</div>
                            </div>
                            <span style="margin-left: 6px; background: rgba(20,184,166,0.15); color: #14b8a6; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(20,184,166,0.3);">
                                ${pc.count || 0} Entries
                            </span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                            <div style="text-align: right; padding-right: 12px; border-right: 1px solid var(--card-border);">
                                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Shift Net</div>
                                <div style="font-size: 18px; font-weight: 900; color: ${pcNet >= 0 ? '#10b981' : '#ef4444'};">${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${_cur}</span></div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Actual Petty Cash (All Shifts)</div>
                                <div style="font-size: 20px; font-weight: 900; color: ${pcAllBal >= 0 ? '#14b8a6' : '#ef4444'};">${pcAllBal >= 0 ? '+' : ''}${pcAllBal.toFixed(dec)} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${_cur}</span></div>
                            </div>
                            <button type="button" onclick="openPettyCashWindow()" style="background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.35); color: #10b981; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                + Book Petty Cash
                            </button>
                            <button type="button" onclick="toggleTotalCollectionCard('petty_cash')" id="btn-toggle-petty_cash" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                ▼ Toggle Child Table
                            </button>
                        </div>
                    </div>
                    <div style="background: rgba(0,0,0,0.15); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                        <div><strong style="color:#10b981;">Income (+):</strong> +${pcIncome.toFixed(dec)} ${_cur}</div>
                        <div><strong style="color:#ef4444;">Expense (-):</strong> -${pcExpense.toFixed(dec)} ${_cur}</div>
                        <div><strong style="color:${pcNet >= 0 ? '#10b981' : '#ef4444'};">Shift Net (=):</strong> ${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} ${_cur}</div>
                        <div><strong style="color:${pcAllBal >= 0 ? '#14b8a6' : '#ef4444'};">Actual Petty Cash (All Shifts):</strong> ${pcAllBal >= 0 ? '+' : ''}${pcAllBal.toFixed(dec)} ${_cur}</div>
                    </div>
                    <div id="content-petty_cash" style="overflow-x: auto; display: block;">
                        ${pcRowsHtml ? `
                        <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                            <thead>
                                <tr style="background: rgba(255,255,255,0.01); border-bottom: 1px solid var(--card-border);">
                                    <th style="padding: 10px 12px; width: 40px; text-align: left;">#</th>
                                    <th style="padding: 10px 12px; text-align: left;">Type</th>
                                    <th style="padding: 10px 12px; text-align: left;">Particulars</th>
                                    <th style="padding: 10px 12px; text-align: left;">Paid To / Received From</th>
                                    <th style="padding: 10px 12px; text-align: left;">Category</th>
                                    <th style="padding: 10px 12px; text-align: left;">Date &amp; Time</th>
                                    <th style="padding: 10px 12px; text-align: left;">Booked By</th>
                                    <th style="padding: 10px 12px; text-align: right;">Amount</th>
                                    <th style="padding: 10px 12px; text-align: left;">Notes</th>
                                </tr>
                            </thead>
                            <tbody>${pcRowsHtml}</tbody>
                            <tfoot>
                                <tr style="background: rgba(255,255,255,0.02); border-top: 2px solid rgba(20,184,166,0.4); font-weight: 800;">
                                    <td colspan="7" style="padding: 12px; text-align: right; color: var(--text-color); font-size: 13px;">NET PETTY CASH:</td>
                                    <td style="padding: 12px; text-align: right; font-size: 15px; color: ${pcNet >= 0 ? '#10b981' : '#ef4444'};">${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} ${_cur}</td>
                                    <td style="padding: 12px; color: var(--text-muted); font-size: 12px;">${pc.count || 0} entries</td>
                                </tr>
                            </tfoot>
                        </table>` : `<div style="padding: 25px; text-align: center; color: var(--text-muted); font-size: 13px;">No petty cash entries recorded in this shift window.</div>`}
                    </div>
                </div>
            `;

            container.innerHTML = html;
        }

        function openPettyCashWindow() {
            selectSection('petty_cash', '💵', 'Petty Cash Book');
        }

        function toggleTotalCollectionCard(catKey) {
            const content = document.getElementById('content-' + catKey);
            const btn = document.getElementById('btn-toggle-' + catKey);
            if (!content) return;
            if (content.style.display === 'none') {
                content.style.display = 'block';
                if (btn) btn.textContent = '▼ Toggle Child Table';
            } else {
                content.style.display = 'none';
                if (btn) btn.textContent = '▶ Expand Child Table';
            }
        }

        function exportAdminTotalCollectionExcel() {
            if (!adminCurrentCollectionData) {
                Swal.fire({
                    title: 'No Data',
                    text: 'Please load a collection report before exporting.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            // If SheetJS is loaded, generate native XLSX
            if (typeof XLSX !== 'undefined') {
                try {
                    const data = adminCurrentCollectionData;
                    const dec = window.PRICE_DECIMALS || 3;
                    const wsData = [];

                    // Title Header
                    wsData.push(['TOTAL COLLECTION REPORT']);
                    wsData.push(['Period:', data.period.start_formatted + ' to ' + data.period.end_formatted]);
                    wsData.push(['Generated At:', new Date().toLocaleString()]);
                    wsData.push([]);

                    // Summary Block
                    wsData.push(['STREAM / PROVIDER', 'AMOUNT (' + _cur + ')', 'TRANSACTIONS']);
                    wsData.push(['Cash Collection (Net in Drawer)', (data.summary.cash_total || 0).toFixed(dec), data.categories.cash ? data.categories.cash.count : 0]);
                    if (parseFloat(data.summary.cash_to_petty_cash || 0) > 0) {
                        wsData.push(['  Gross Cash Sales', (data.summary.cash_gross_total || 0).toFixed(dec), '']);
                        wsData.push(['  Less: Transferred to Petty Cash', '-' + (data.summary.cash_to_petty_cash || 0).toFixed(dec), '']);
                    }
                    wsData.push(['Card Payment Collection', (data.summary.card_total || 0).toFixed(dec), data.categories.card ? data.categories.card.count : 0]);
                    wsData.push(['QR / BenefitPay Collection', (data.summary.qr_total || 0).toFixed(dec), data.categories.qr ? data.categories.qr.count : 0]);
                    if (Array.isArray(data.categories.online_providers)) {
                        data.categories.online_providers.forEach(p => {
                            wsData.push(['Online - ' + p.name, (p.total || 0).toFixed(dec), p.count || 0]);
                        });
                    }
                    wsData.push(['GRAND TOTAL COLLECTION', (data.summary.grand_total || 0).toFixed(dec), data.summary.total_bills || 0]);
                    if (data.categories.petty_cash) {
                        const pc = data.categories.petty_cash;
                        wsData.push(['Petty Cash Income (+)', parseFloat(pc.income_total || 0).toFixed(dec), '']);
                        wsData.push(['Petty Cash Expense (-)', parseFloat(pc.expense_total || 0).toFixed(dec), '']);
                        wsData.push(['Petty Cash Net (Shift)', parseFloat(pc.net_total || 0).toFixed(dec), pc.count || 0]);
                        wsData.push(['Actual Petty Cash (All Shifts)', parseFloat(pc.all_shifts_balance !== undefined ? pc.all_shifts_balance : (pc.net_total || 0)).toFixed(dec), '']);
                    }
                    wsData.push([]);

                    // Helper to add standard category
                    function appendCatToSheet(catTitle, catObj) {
                        if (!catObj) return;
                        wsData.push(['--- ' + catTitle.toUpperCase() + ' (Total: ' + (catObj.total || 0).toFixed(dec) + ' ' + _cur + ', ' + (catObj.count || 0) + ' items) ---']);
                        wsData.push(['Bill #', 'Order / Ref', 'Type', 'Date & Time', 'Cashier', 'Amount (' + _cur + ')', 'Notes']);
                        (catObj.items || []).forEach(it => {
                            wsData.push([
                                it.bill_number,
                                it.reference,
                                (it.order_type || '').toUpperCase(),
                                it.created_at_formatted,
                                it.cashier_name,
                                parseFloat(it.amount || 0).toFixed(dec),
                                it.split_note || ''
                            ]);
                        });
                        wsData.push(['SUBTOTAL ' + catTitle.toUpperCase(), '', '', '', '', (catObj.total || 0).toFixed(dec), (catObj.count || 0) + ' items']);
                        wsData.push([]);
                    }

                    appendCatToSheet('Cash Collection', data.categories.cash);
                    appendCatToSheet('Card Payment Collection', data.categories.card);
                    appendCatToSheet('QR / BenefitPay Collection', data.categories.qr);

                    // Online Providers
                    if (Array.isArray(data.categories.online_providers)) {
                        data.categories.online_providers.forEach(p => {
                            wsData.push(['--- ONLINE: ' + p.name.toUpperCase() + ' (Net Total: ' + (p.total || 0).toFixed(dec) + ' ' + _cur + ', ' + (p.count || 0) + ' orders) ---']);
                            wsData.push(['Bill #', 'Platform Ref', 'Date & Time', 'Cashier', 'Food Subtotal', 'Service Fee', 'Delivery Fee', 'Discount', 'Net Collected (' + _cur + ')', 'Notes']);
                            (p.items || []).forEach(it => {
                                wsData.push([
                                    it.bill_number,
                                    it.reference,
                                    it.created_at_formatted,
                                    it.cashier_name,
                                    parseFloat(it.subtotal || 0).toFixed(dec),
                                    parseFloat(it.service_fee || 0).toFixed(dec),
                                    parseFloat(it.delivery_fee || 0).toFixed(dec),
                                    parseFloat(it.discount_amount || 0).toFixed(dec),
                                    parseFloat(it.amount || 0).toFixed(dec),
                                    it.split_note || ''
                                ]);
                            });
                            wsData.push([
                                'SUBTOTAL ONLINE ' + p.name.toUpperCase(),
                                '',
                                '',
                                '',
                                (p.food_subtotal || 0).toFixed(dec),
                                (p.service_fee || 0).toFixed(dec),
                                (p.delivery_fee || 0).toFixed(dec),
                                (p.discount_amount || 0).toFixed(dec),
                                (p.total || 0).toFixed(dec),
                                (p.count || 0) + ' orders'
                            ]);
                            wsData.push([]);
                        });
                    }

                    // Splits
                    if (Array.isArray(data.categories.splits) && data.categories.splits.length > 0) {
                        wsData.push(['--- SPLIT PAYMENTS AUDIT BREAKDOWN ---']);
                        wsData.push(['Bill #', 'Order / Ref', 'Date & Time', 'Cashier', 'Bill Grand Total', 'Cash Amount', 'Card Amount', 'QR Amount', 'Online Amount']);
                        data.categories.splits.forEach(sp => {
                            wsData.push([
                                sp.bill_number,
                                sp.reference,
                                sp.created_at_formatted,
                                sp.cashier_name,
                                parseFloat(sp.grand_total || 0).toFixed(dec),
                                parseFloat(sp.cash_amount || 0).toFixed(dec),
                                parseFloat(sp.card_amount || 0).toFixed(dec),
                                parseFloat(sp.qr_amount || 0).toFixed(dec),
                                parseFloat(sp.online_amount || 0).toFixed(dec)
                            ]);
                        });
                        wsData.push([]);
                    }

                    // Petty Cash Transactions
                    const pcExp = data.categories.petty_cash || { items: [], income_total: 0, expense_total: 0, net_total: 0, count: 0 };
                    wsData.push(['--- PETTY CASH TRANSACTIONS (Income: +' + parseFloat(pcExp.income_total || 0).toFixed(dec) + ' ' + _cur + ', Expense: -' + parseFloat(pcExp.expense_total || 0).toFixed(dec) + ' ' + _cur + ', Net: ' + parseFloat(pcExp.net_total || 0).toFixed(dec) + ' ' + _cur + ') ---']);
                    wsData.push(['Type', 'Particulars', 'Paid To / Received From', 'Category', 'Date & Time', 'Booked By', 'Amount (' + _cur + ')', 'Notes']);
                    (pcExp.items || []).forEach(it => {
                        wsData.push([
                            (it.entry_type || '').toUpperCase(),
                            it.title,
                            it.party_name || '-',
                            it.category,
                            it.entry_datetime_formatted,
                            it.user_name,
                            (it.entry_type === 'income' ? '+' : '-') + parseFloat(it.amount || 0).toFixed(dec),
                            it.notes || ''
                        ]);
                    });
                    wsData.push(['NET PETTY CASH', '', '', '', '', '', parseFloat(pcExp.net_total || 0).toFixed(dec), (pcExp.count || 0) + ' entries']);
                    wsData.push([]);

                    const wb = XLSX.utils.book_new();
                    const ws = XLSX.utils.aoa_to_sheet(wsData);

                    ws['!cols'] = [
                        { wch: 18 }, { wch: 28 }, { wch: 16 }, { wch: 22 }, { wch: 16 }, { wch: 16 }, { wch: 24 }
                    ];

                    XLSX.utils.book_append_sheet(wb, ws, "Collection_Report");
                    const filename = `Total_Collection_Report_${new Date().toISOString().slice(0,10)}.xlsx`;
                    XLSX.writeFile(wb, filename);

                    Swal.fire({
                        title: 'Excel Exported!',
                        text: `File "${filename}" has been generated and downloaded.`,
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    return;
                } catch (e) {
                    console.error('SheetJS generation error, falling back to server CSV:', e);
                }
            }

            exportAdminTotalCollectionCsv();
        }

        function exportAdminTotalCollectionCsv() {
            const fromDateEl = document.getElementById('admin-tc-from-date');
            const toDateEl = document.getElementById('admin-tc-to-date');
            const fromTimeEl = document.getElementById('admin-tc-from-time');
            const toTimeEl = document.getElementById('admin-tc-to-time');
            const cashierEl = document.getElementById('admin-tc-cashier');

            const fromDateTime = fromDateEl ? fromDateEl.value + ' ' + (fromTimeEl ? fromTimeEl.value + ':00' : '00:00:00') : '';
            const toDateTime = toDateEl ? toDateEl.value + ' ' + (toTimeEl ? toTimeEl.value + ':59' : '23:59:59') : '';
            const cashierId = cashierEl ? cashierEl.value : 'all';

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            window.location.href = `${basePath}/reports/total-collection/export?startDateTime=${encodeURIComponent(fromDateTime)}&endDateTime=${encodeURIComponent(toDateTime)}&cashierId=${encodeURIComponent(cashierId)}`;
        }

        function printAdminTotalCollection() {
            if (!adminCurrentCollectionData) {
                Swal.fire({
                    title: 'No Data',
                    text: 'Please load a collection report before printing.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            const data = adminCurrentCollectionData;
            const dec = window.PRICE_DECIMALS || 3;
            const containerHtml = document.getElementById('admin-tc-categories-container').innerHTML;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Total Collection Report</title>
                    <style>
                        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 20px; color: #111; background: #fff; }
                        h1 { font-size: 20px; margin-bottom: 4px; }
                        .meta { font-size: 13px; color: #555; margin-bottom: 20px; }
                        .kpi-row { display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
                        .kpi-card { border: 1px solid #ddd; padding: 12px 18px; border-radius: 8px; flex: 1; min-width: 140px; }
                        .kpi-title { font-size: 11px; text-transform: uppercase; color: #666; font-weight: 700; margin-bottom: 4px; }
                        .kpi-val { font-size: 20px; font-weight: 800; }
                        .panel-card { border: 1px solid #ccc !important; margin-bottom: 20px; border-radius: 8px; page-break-inside: avoid; }
                        table { width: 100%; border-collapse: collapse; font-size: 12px; }
                        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
                        th { background: #f5f5f5; font-weight: 700; }
                        tfoot td { background: #f9f9f9; font-weight: 800; }
                        button { display: none !important; }
                        @media print {
                            body { margin: 10px; }
                        }
                    </style>
                </head>
                <body>
                    <h1>💰 TOTAL COLLECTION REPORT</h1>
                    <div class="meta">
                        <strong>Period:</strong> ${data.period.start_formatted} to ${data.period.end_formatted} | 
                        <strong>Generated:</strong> ${new Date().toLocaleString()}
                    </div>
                    <div class="kpi-row">
                        <div class="kpi-card"><div class="kpi-title">Cash Collection</div><div class="kpi-val">${(data.summary.cash_total || 0).toFixed(dec)} ${_cur}</div></div>
                        <div class="kpi-card"><div class="kpi-title">Card Collection</div><div class="kpi-val">${(data.summary.card_total || 0).toFixed(dec)} ${_cur}</div></div>
                        <div class="kpi-card"><div class="kpi-title">QR Pay Collection</div><div class="kpi-val">${(data.summary.qr_total || 0).toFixed(dec)} ${_cur}</div></div>
                        <div class="kpi-card"><div class="kpi-title">Online Platforms</div><div class="kpi-val">${(data.summary.online_total || 0).toFixed(dec)} ${_cur}</div></div>
                        <div class="kpi-card" style="border: 2px solid #059669;"><div class="kpi-title" style="color:#059669;">Grand Total</div><div class="kpi-val" style="color:#059669;">${(data.summary.grand_total || 0).toFixed(dec)} ${_cur}</div></div>
                    </div>
                    ${containerHtml}
                </body>
                </html>
            `);
            printWindow.document.close();
            setTimeout(() => {
                printWindow.focus();
                printWindow.print();
            }, 350);
        }

        let fastMovingTable = null;
        let highRevenueTable = null;
        let analyticsDataGlobal = null;

        let itemInsightsTable = null;

        function loadItemInsights() {
            const startDate = document.getElementById('insights-from').value || '';
            const endDate = document.getElementById('insights-to').value || '';
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            
            fetch(basePath + `/reports/item-insights?startDate=${startDate}&endDate=${endDate}`)
                .then(res => res.json())
                .then(data => {
                    if ($.fn.DataTable.isDataTable('#insights-table')) {
                        $('#insights-table').DataTable().destroy();
                    }
                    const tbody = document.querySelector('#insights-table tbody');
                    tbody.innerHTML = '';
                    
                    let totalQty = 0;
                    let totalRev = 0;
                    let totalCost = 0;
                    let totalProfit = 0;
                    
                    if (data.status === 'success' && data.data && data.data.length > 0) {
                        data.data.forEach(item => {
                            totalQty += parseFloat(item.total_sold) || 0;
                            totalRev += parseFloat(item.total_revenue) || 0;
                            totalCost += parseFloat(item.total_expense) || 0;
                            totalProfit += parseFloat(item.total_profit) || 0;
                            
                            tbody.innerHTML += `
                                <tr>
                                    <td>${item.product_name}</td>
                                    <td>${item.total_sold}</td>
                                    <td style="text-align: right;">${_cur} ${parseFloat(item.total_revenue).toFixed(window.PRICE_DECIMALS)}</td>
                                    <td style="text-align: right;">${_cur} ${parseFloat(item.total_expense).toFixed(window.PRICE_DECIMALS)}</td>
                                    <td style="text-align: right; color: ${item.total_profit >= 0 ? 'var(--accent-green)' : 'var(--accent-red)'}; font-weight: bold;">
                                        ${item.total_profit >= 0 ? '+' : ''}${_cur} ${parseFloat(item.total_profit).toFixed(window.PRICE_DECIMALS)}
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="table-status" style="background: ${item.margin_percent >= 30 ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)'}; color: ${item.margin_percent >= 30 ? 'var(--accent-green)' : 'var(--accent-red)'}; border-color: transparent;">
                                            ${item.margin_percent}%
                                        </span>
                                    </td>
                                </tr>
                            `;
                        });
                    }
                    
                    document.getElementById('insights-total-qty').textContent = totalQty;
                    document.getElementById('insights-total-rev').textContent = _cur + ' ' + totalRev.toFixed(window.PRICE_DECIMALS);
                    document.getElementById('insights-total-cost').textContent = _cur + ' ' + totalCost.toFixed(window.PRICE_DECIMALS);
                    
                    document.getElementById('insights-total-profit').textContent = (totalProfit >= 0 ? '+' : '') + _cur + ' ' + totalProfit.toFixed(window.PRICE_DECIMALS);
                    document.getElementById('insights-total-profit').style.color = totalProfit >= 0 ? 'var(--accent-green)' : 'var(--accent-red)';
                    
                    let totalMargin = totalRev > 0 ? (totalProfit / totalRev) * 100 : 0;
                    document.getElementById('insights-total-margin').textContent = totalMargin.toFixed(2) + '%';
                    document.getElementById('insights-total-margin').style.color = totalMargin >= 30 ? 'var(--accent-green)' : 'var(--accent-red)';
                    
                    itemInsightsTable = $('#insights-table').DataTable({
                        destroy: true,
                        "pageLength": 25,
                        "order": [[1, "desc"]],
                        language: {
                            emptyTable: "No item insights data available"
                        }
                    });
                })
                .catch(err => {
                    console.error("Error loading item insights:", err);
                });
        }

        function loadAnalyticsReport() {
            const startDate = document.getElementById('analytics-start-date').value;
            const endDate = document.getElementById('analytics-end-date').value;
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;

            fetch(basePath + '/analytics/json?start_date=' + startDate + '&end_date=' + endDate)
                .then(res => res.json())
                .then(data => {
                    analyticsDataGlobal = (data.success && data.report) ? data.report : [];

                    if ($.fn.DataTable.isDataTable('#fast-moving-table')) {
                        $('#fast-moving-table').DataTable().destroy();
                    }
                    if ($.fn.DataTable.isDataTable('#high-revenue-table')) {
                        $('#high-revenue-table').DataTable().destroy();
                    }

                    const fmTbody = document.getElementById('fast-moving-tbody');
                    const hrTbody = document.getElementById('high-revenue-tbody');
                    fmTbody.innerHTML = '';
                    hrTbody.innerHTML = '';

                    let totalQty = 0;
                    let totalRevenue = 0.0;
                    let topQtyProduct = 'None';
                    let maxQty = 0;
                    let topRevProduct = 'None';
                    let maxRevenue = 0.0;

                    if (data.success && data.report && data.report.length > 0) {
                        const fmData = [...data.report].sort((a, b) => parseInt(b.total_qty_sold) - parseInt(a.total_qty_sold));
                        const hrData = [...data.report].sort((a, b) => parseFloat(b.total_revenue) - parseFloat(a.total_revenue));

                        data.report.forEach(item => {
                            const qty = parseInt(item.total_qty_sold);
                            const rev = parseFloat(item.total_revenue);

                            totalQty += qty;
                            totalRevenue += rev;

                            if (qty > maxQty) {
                                maxQty = qty;
                                topQtyProduct = item.product_name;
                            }
                            if (rev > maxRevenue) {
                                maxRevenue = rev;
                                topRevProduct = item.product_name;
                            }
                        });

                        fmData.forEach(item => {
                            fmTbody.innerHTML += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 12px; font-weight:600; text-align:left;">${htmlspecialchars(item.product_name)}</td>
                                    <td style="padding: 12px; color: var(--text-muted); text-align:left;">${htmlspecialchars(item.category_name)}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:700;">${item.total_qty_sold}</td>
                                </tr>
                            `;
                        });

                        hrData.forEach(item => {
                            hrTbody.innerHTML += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 12px; font-weight:600; text-align:left;">${htmlspecialchars(item.product_name)}</td>
                                    <td style="padding: 12px; color: var(--text-muted); text-align:left;">${htmlspecialchars(item.category_name)}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:700; color: var(--accent-green); font-family: monospace;">${parseFloat(item.total_revenue).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                </tr>
                            `;
                        });
                    }

                    document.getElementById('kpi-total-qty').innerText = totalQty;
                    document.getElementById('kpi-total-revenue').innerText = totalRevenue.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('kpi-top-product').innerText = totalQty > 0 ? `${topQtyProduct} (${maxQty} sold)` : 'None';

                    fastMovingTable = $('#fast-moving-table').DataTable({
                        destroy: true,
                        dom: 'rtip',
                        pageLength: 5,
                        order: [[2, 'desc']],
                        language: {
                            paginate: { previous: "◀", next: "▶" },
                            emptyTable: "No sales data available"
                        }
                    });

                    highRevenueTable = $('#high-revenue-table').DataTable({
                        destroy: true,
                        dom: 'rtip',
                        pageLength: 5,
                        order: [[2, 'desc']],
                        language: {
                            paginate: { previous: "◀", next: "▶" },
                            emptyTable: "No sales data available"
                        }
                    });
                })
                .catch(err => console.error('Error loading sales analytics:', err));
        }

        function exportAnalyticsToExcel() {
            if (!analyticsDataGlobal || analyticsDataGlobal.length === 0) {
                Swal.fire({
                    title: 'No Data',
                    text: 'There is no data to export for the selected period.',
                    icon: 'info',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            let csvContent = "";
            csvContent += '"Product ID","Product Name","Category","Price","Total Quantity Sold","Total Revenue"\n';

            analyticsDataGlobal.forEach(item => {
                const name = item.product_name.replace(/"/g, '""');
                const cat = item.category_name.replace(/"/g, '""');
                csvContent += `"${item.id}","${name}","${cat}","${parseFloat(item.price).toFixed(window.PRICE_DECIMALS || 3)}","${item.total_qty_sold}","${parseFloat(item.total_revenue).toFixed(window.PRICE_DECIMALS || 3)}"\n`;
            });

            const start = document.getElementById('analytics-start-date').value || 'report';
            const end = document.getElementById('analytics-end-date').value || 'report';
            const filename = `Product_Sales_Analytics_${start}_to_${end}.csv`;

            const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            if (link.download !== undefined) {
                const url = URL.createObjectURL(blob);
                link.setAttribute("href", url);
                link.setAttribute("download", filename);
                link.style.visibility = "hidden";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }

        let waiterPerformanceTable = null;
        let waiterPerformanceDataGlobal = null;
        let waiterOrdersModalState = { waiterId: 0, waiterName: '', sortDir: 'DESC' };

        function formatWaiterLocalYmd(d) {
            const yr = d.getFullYear();
            const mo = String(d.getMonth() + 1).padStart(2, '0');
            const dy = String(d.getDate()).padStart(2, '0');
            return `${yr}-${mo}-${dy}`;
        }

        function setWaiterShiftPreset(preset, btnEl) {
            const now = new Date();
            const startInput = document.getElementById('waiter-start-date');
            const startTimeInput = document.getElementById('waiter-start-time');
            const endInput = document.getElementById('waiter-end-date');
            const endTimeInput = document.getElementById('waiter-end-time');

            document.querySelectorAll('.waiter-shift-btn').forEach(b => {
                b.classList.remove('active');
                b.style.background = 'transparent';
                b.style.color = 'inherit';
                b.style.borderColor = 'rgba(148,163,184,0.35)';
            });
            if (btnEl) {
                btnEl.classList.add('active');
                btnEl.style.background = '#6366f1';
                btnEl.style.color = '#fff';
                btnEl.style.borderColor = '#6366f1';
            }

            if (preset === 'current' || preset === 'yesterday_shift') {
                const win = window.getShopShiftWindow(preset === 'yesterday_shift' ? 'yesterday_shift' : 'today');
                startInput.value = win.startDate;
                startTimeInput.value = win.startTime;
                endInput.value = win.endDate;
                endTimeInput.value = win.endTime;
            } else if (preset === 'today') {
                const todayStr = formatWaiterLocalYmd(now);
                startInput.value = todayStr;
                startTimeInput.value = '00:00';
                endInput.value = todayStr;
                endTimeInput.value = '23:59';
            } else if (preset === 'yesterday') {
                const yest = new Date(now);
                yest.setDate(yest.getDate() - 1);
                const yestStr = formatWaiterLocalYmd(yest);
                startInput.value = yestStr;
                startTimeInput.value = '00:00';
                endInput.value = yestStr;
                endTimeInput.value = '23:59';
            } else if (preset === 'last30') {
                const s30 = new Date(now);
                s30.setDate(s30.getDate() - 30);
                startInput.value = formatWaiterLocalYmd(s30);
                startTimeInput.value = '00:00';
                endInput.value = formatWaiterLocalYmd(now);
                endTimeInput.value = '23:59';
            }

            loadWaiterPerformanceReport();
        }

        function formatWaiterOrderTimestamp(dtStr) {
            if (!dtStr) return { html: '<span style="color:var(--text-muted);">—</span>', orderVal: 0, plain: '—' };
            const parsed = new Date(dtStr.replace(' ', 'T'));
            const ts = isNaN(parsed.getTime()) ? 0 : parsed.getTime();
            const datePart = dtStr.slice(0, 10);
            const timePart = isNaN(parsed.getTime())
                ? dtStr.slice(11, 19)
                : parsed.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            return {
                html: `<div style="line-height:1.25;"><div style="font-weight:600; font-size:12px;">${timePart}</div><div style="font-size:11px; color:var(--text-muted);">${datePart}</div></div>`,
                orderVal: ts,
                plain: `${datePart} ${timePart}`
            };
        }

        function getWaiterSortOrderArray() {
            const sortVal = document.getElementById('waiter-table-sort') ? document.getElementById('waiter-table-sort').value : 'revenue_desc';
            switch (sortVal) {
                case 'last_order_desc': return [[8, 'desc'], [9, 'desc']];
                case 'last_order_asc': return [[8, 'asc'], [9, 'desc']];
                case 'first_order_asc': return [[7, 'asc'], [9, 'desc']];
                case 'first_order_desc': return [[7, 'desc'], [9, 'desc']];
                case 'orders_desc': return [[4, 'desc'], [9, 'desc']];
                case 'revenue_desc':
                default: return [[9, 'desc'], [8, 'desc']];
            }
        }

        function applyWaiterTableSort() {
            if (waiterPerformanceTable) {
                waiterPerformanceTable.order(getWaiterSortOrderArray()).draw();
            }
        }

        function escapeWaiterHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
        }

        function loadWaiterPerformanceReport() {
            const startDate = document.getElementById('waiter-start-date').value;
            const startTime = document.getElementById('waiter-start-time').value || (window.SHOP_SHIFT?.start_time || '15:00');
            const endDate = document.getElementById('waiter-end-date').value;
            const endTime = document.getElementById('waiter-end-time').value || (window.SHOP_SHIFT?.end_time || '04:00');
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';

            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const query = `start_date=${encodeURIComponent(startDate)}&start_time=${encodeURIComponent(startTime)}&end_date=${encodeURIComponent(endDate)}&end_time=${encodeURIComponent(endTime)}`;

            fetch(basePath + '/waiter-performance/json?' + query)
                .then(res => res.json())
                .then(data => {
                    waiterPerformanceDataGlobal = (data.success && data.report) ? data.report : [];

                    if (data.period && document.getElementById('waiter-period-badge')) {
                        document.getElementById('waiter-period-badge').textContent = `📅 ${data.period.start} → ${data.period.end}`;
                    }

                    if ($.fn.DataTable.isDataTable('#waiter-performance-table')) {
                        $('#waiter-performance-table').DataTable().destroy();
                    }

                    const tbody = document.getElementById('waiter-performance-table-body');
                    tbody.innerHTML = '';

                    if (data.success && data.report && data.report.length > 0) {
                        data.report.forEach(row => {
                            const statusLabel = parseInt(row.is_active) === 1 
                                ? '<span style="background:rgba(16,185,129,0.15); color:var(--accent-green); padding:2px 8px; border-radius:6px; font-size:11px; font-weight:600;">Active</span>' 
                                : '<span style="background:rgba(239,68,68,0.15); color:var(--accent-red); padding:2px 8px; border-radius:6px; font-size:11px; font-weight:600;">Deactivated</span>';

                            const firstFmt = formatWaiterOrderTimestamp(row.first_order_at);
                            const lastFmt = formatWaiterOrderTimestamp(row.last_order_at);
                            const totalOrders = parseInt(row.total_orders || 0);
                            const paidOrders = parseInt(row.paid_orders || 0);
                            const cancelledOrders = parseInt(row.cancelled_orders || 0);
                            const safeName = escapeWaiterHtml(row.waiter_name);
                            const safeUser = escapeWaiterHtml(row.username);
                            const viewBtn = totalOrders > 0
                                ? `<button type="button" onclick="viewWaiterOrdersByTime(${parseInt(row.waiter_id)}, '${safeName.replace(/'/g, "\\'")}', 'DESC')" style="padding:5px 10px; font-size:11px; font-weight:600; border-radius:6px; border:1px solid rgba(99,102,241,0.45); background:rgba(99,102,241,0.12); color:#818cf8; cursor:pointer;">🕒 Orders (${totalOrders})</button>`
                                : `<span style="font-size:11px; color:var(--text-muted);">No orders</span>`;
                            
                            tbody.innerHTML += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 12px; font-weight:600;">#${row.waiter_id}</td>
                                    <td style="padding: 12px; font-weight:600;">${safeName}</td>
                                    <td style="padding: 12px; color:var(--text-muted);">${safeUser}</td>
                                    <td style="padding: 12px; text-align:center;">${statusLabel}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:700;">${totalOrders}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:700; color:var(--accent-orange);">${paidOrders}</td>
                                    <td style="padding: 12px; text-align:right; font-weight:600; color:${cancelledOrders > 0 ? 'var(--accent-red)' : 'var(--text-muted)'};">${cancelledOrders}</td>
                                    <td data-order="${firstFmt.orderVal}" style="padding: 10px 12px; text-align:center;">${firstFmt.html}</td>
                                    <td data-order="${lastFmt.orderVal}" style="padding: 10px 12px; text-align:center;">${lastFmt.html}</td>
                                    <td data-order="${parseFloat(row.total_revenue || 0)}" style="padding: 12px; text-align:right; font-weight:700; color:var(--accent-green);">${parseFloat(row.total_revenue || 0).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 10px 12px; text-align:center;">${viewBtn}</td>
                                </tr>
                            `;
                        });
                    }

                    // Initialize DataTable
                    waiterPerformanceTable = $('#waiter-performance-table').DataTable({
                        destroy: true,
                        dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                        pageLength: 10,
                        lengthChange: true,
                        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                        order: getWaiterSortOrderArray(),
                        columnDefs: [{ orderable: false, targets: [10] }],
                        language: {
                            search: "🔍 Search:",
                            lengthMenu: "Show _MENU_ entries",
                            emptyTable: "No waiter performance records found for selected time window"
                        }
                    });
                })
                .catch(err => console.error('Error fetching waiter performance report:', err));
        }

        function viewWaiterOrdersByTime(waiterId, waiterName, sortDir) {
            waiterOrdersModalState = {
                waiterId: waiterId,
                waiterName: waiterName,
                sortDir: (sortDir === 'ASC' ? 'ASC' : 'DESC')
            };

            const modal = document.getElementById('waiter-orders-modal');
            const titleEl = document.getElementById('waiter-orders-modal-title');
            const periodEl = document.getElementById('waiter-orders-modal-period');
            const summaryEl = document.getElementById('waiter-orders-modal-summary');
            const bodyEl = document.getElementById('waiter-orders-modal-body');
            const sortBtn = document.getElementById('waiter-orders-sort-btn');

            titleEl.textContent = `🕒 Orders by ${waiterName} (#${waiterId})`;
            sortBtn.textContent = waiterOrdersModalState.sortDir === 'ASC'
                ? '🔼 Time: Oldest First (ASC)'
                : '🔽 Time: Latest First (DESC)';
            bodyEl.innerHTML = '<tr><td colspan="6" style="padding:24px; text-align:center; color:var(--text-muted);">Loading orders...</td></tr>';
            summaryEl.innerHTML = '';
            modal.style.display = 'flex';

            const startDate = document.getElementById('waiter-start-date').value;
            const startTime = document.getElementById('waiter-start-time').value || (window.SHOP_SHIFT?.start_time || '15:00');
            const endDate = document.getElementById('waiter-end-date').value;
            const endTime = document.getElementById('waiter-end-time').value || (window.SHOP_SHIFT?.end_time || '04:00');
            const cur = '<?= htmlspecialchars($settings['currency_code']) ?>';
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const query = `start_date=${encodeURIComponent(startDate)}&start_time=${encodeURIComponent(startTime)}&end_date=${encodeURIComponent(endDate)}&end_time=${encodeURIComponent(endTime)}&waiter_id=${encodeURIComponent(waiterId)}&sort=${encodeURIComponent(waiterOrdersModalState.sortDir)}`;

            fetch(basePath + '/waiter-performance/json?' + query)
                .then(res => res.json())
                .then(data => {
                    if (data.period) {
                        periodEl.textContent = `Shift Window: ${data.period.start} → ${data.period.end}`;
                    }
                    const orders = (data.success && Array.isArray(data.orders)) ? data.orders : [];
                    if (orders.length === 0) {
                        bodyEl.innerHTML = '<tr><td colspan="6" style="padding:24px; text-align:center; color:var(--text-muted);">No orders found in this time range.</td></tr>';
                        summaryEl.innerHTML = '<span>Orders: 0</span>';
                        return;
                    }

                    let paidCount = 0;
                    let totalRev = 0;
                    bodyEl.innerHTML = '';
                    orders.forEach(o => {
                        const fmt = formatWaiterOrderTimestamp(o.created_at);
                        const amt = parseFloat(o.grand_total || 0);
                        if (o.bill_status === 'paid') {
                            paidCount++;
                            totalRev += amt;
                        }
                        const statusColor = o.order_status === 'cancelled'
                            ? 'var(--accent-red)'
                            : (o.bill_status === 'paid' ? 'var(--accent-green)' : 'var(--accent-orange)');
                        const tableLabel = o.table_number ? `${escapeWaiterHtml(o.order_type || 'dine_in')} (${escapeWaiterHtml(o.table_number)})` : escapeWaiterHtml(o.order_type || '—');
                        const payLabel = o.bill_status === 'paid'
                            ? `<span style="color:var(--accent-green); font-weight:600;">${escapeWaiterHtml(o.payment_method || 'Paid')}</span>`
                            : `<span style="color:var(--text-muted);">${escapeWaiterHtml(o.bill_status || 'Unpaid')}</span>`;

                        bodyEl.innerHTML += `
                            <tr style="border-bottom:1px solid rgba(148,163,184,0.12);">
                                <td style="padding:9px 10px; font-weight:700;">#${o.order_id}</td>
                                <td style="padding:9px 10px;">${fmt.html}</td>
                                <td style="padding:9px 10px;">${tableLabel}</td>
                                <td style="padding:9px 10px; font-weight:600; color:${statusColor}; text-transform:capitalize;">${escapeWaiterHtml(o.order_status || '—')}</td>
                                <td style="padding:9px 10px;">${payLabel}</td>
                                <td style="padding:9px 10px; text-align:right; font-weight:700;">${amt.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                            </tr>
                        `;
                    });

                    summaryEl.innerHTML = `
                        <span>🧾 Orders in Shift: <strong>${orders.length}</strong></span>
                        <span>✅ Paid Orders: <strong>${paidCount}</strong></span>
                        <span>💰 Shift Revenue: <strong style="color:var(--accent-green);">${totalRev.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</strong></span>
                    `;
                })
                .catch(err => {
                    console.error('Error loading waiter order breakdown:', err);
                    bodyEl.innerHTML = '<tr><td colspan="6" style="padding:24px; text-align:center; color:var(--accent-red);">Failed to load order details.</td></tr>';
                });
        }

        function toggleWaiterOrdersSort() {
            const nextDir = waiterOrdersModalState.sortDir === 'ASC' ? 'DESC' : 'ASC';
            viewWaiterOrdersByTime(waiterOrdersModalState.waiterId, waiterOrdersModalState.waiterName, nextDir);
        }

        function closeWaiterOrdersModal() {
            const modal = document.getElementById('waiter-orders-modal');
            if (modal) modal.style.display = 'none';
        }

        function exportWaiterPerformanceToExcel() {
            if (!waiterPerformanceDataGlobal || waiterPerformanceDataGlobal.length === 0) {
                Swal.fire({
                    title: 'No Data',
                    text: 'There is no data to export for the selected period.',
                    icon: 'info',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            const startDate = document.getElementById('waiter-start-date').value || 'report';
            const startTime = document.getElementById('waiter-start-time').value || '15:00';
            const endDate = document.getElementById('waiter-end-date').value || 'report';
            const endTime = document.getElementById('waiter-end-time').value || '04:00';

            let csvContent = "";
            csvContent += `"Shift Period","${startDate} ${startTime} to ${endDate} ${endTime}"\n`;
            csvContent += '"Waiter ID","Waiter Name","Username","Status","Orders Taken","Paid Orders","Cancelled Orders","First Order Time","Last Order Time","Total Revenue"\n';

            waiterPerformanceDataGlobal.forEach(row => {
                const statusText = parseInt(row.is_active) === 1 ? "Active" : "Deactivated";
                const wName = (row.waiter_name || '').replace(/"/g, '""');
                const uName = (row.username || '').replace(/"/g, '""');
                const firstAt = row.first_order_at || '';
                const lastAt = row.last_order_at || '';
                csvContent += `"${row.waiter_id}","${wName}","${uName}","${statusText}","${row.total_orders}","${row.paid_orders}","${row.cancelled_orders || 0}","${firstAt}","${lastAt}","${parseFloat(row.total_revenue || 0).toFixed(window.PRICE_DECIMALS || 3)}"\n`;
            });

            const filename = `Waiter_Performance_${startDate}_${startTime.replace(':', '')}_to_${endDate}_${endTime.replace(':', '')}.csv`;

            const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            if (link.download !== undefined) {
                const url = URL.createObjectURL(blob);
                link.setAttribute("href", url);
                link.setAttribute("download", filename);
                link.style.visibility = "hidden";
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }

        $(document).ready(function() {
            $('#categories-table').DataTable({
                dom: '<"dt-header"f>rt<"dt-footer"ip>',
                pageLength: 10,
                lengthChange: false,
                order: [],
                language: {
                    search: "🔍 Search:"
                }
            });
            
            productsTable = $('#products-table').DataTable({
                dom: '<"dt-header"f>rt<"dt-footer"ip>',
                pageLength: 15,
                lengthChange: false,
                order: [],
                language: {
                    search: "🔍 Search:"
                }
            });
        });

        function resetUserPasswordPrompt(userId, userName) {
            Swal.fire({
                title: 'Reset Password',
                text: 'Enter a new password for ' + userName + ':',
                input: 'password',
                inputPlaceholder: 'Enter new password...',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                showCancelButton: true,
                confirmButtonText: 'Reset Password',
                showLoaderOnConfirm: true,
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                preConfirm: (newPassword) => {
                    if (!newPassword || newPassword.trim() === '') {
                        Swal.showValidationMessage('Password cannot be empty');
                        return false;
                    }
                    const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                    return fetch(basePath + '/users/reset-password/' + userId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'new_password=' + encodeURIComponent(newPassword)
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.statusText);
                        }
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Password has been successfully updated.',
                        icon: 'success',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                }
            });
        }

        function togglePlatformAJAX(platformId, checkbox) {
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            fetch(basePath + '/platforms/status/' + platformId + '?ajax=1', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error("Network error");
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    const labelSpan = document.getElementById(`platform-status-label-${platformId}`);
                    if (data.new_status === 'active') {
                        labelSpan.innerText = 'Active';
                        labelSpan.style.background = 'rgba(16, 185, 129, 0.1)';
                        labelSpan.style.color = '#10b981';
                        checkbox.checked = true;
                    } else {
                        labelSpan.innerText = 'Inactive';
                        labelSpan.style.background = 'rgba(239, 68, 68, 0.1)';
                        labelSpan.style.color = '#ef4444';
                        checkbox.checked = false;
                    }
                }
            })
            .catch(err => {
                console.error(err);
                checkbox.checked = !checkbox.checked; // Revert switch if failed
                Swal.fire('Error', 'Failed to toggle platform status.', 'error');
            });
        }

        function editPlatform(platform) {
            document.getElementById('platform-id').value = platform.id;
            document.getElementById('platform-name').value = platform.name;
            document.getElementById('platform-markup').value = parseFloat(platform.markup_percent || 0);
            document.getElementById('platform-form-title').innerText = 'Edit Online Platform';
            document.getElementById('platform-submit-btn').innerText = 'Update Platform';
            document.getElementById('platform-cancel-btn').style.display = 'inline-block';
            document.getElementById('platform-name').focus();
        }

        function cancelPlatformEdit() {
            document.getElementById('platform-id').value = '';
            document.getElementById('platform-name').value = '';
            document.getElementById('platform-markup').value = '0';
            document.getElementById('platform-form-title').innerText = 'Add Online Platform';
            document.getElementById('platform-submit-btn').innerText = 'Add Platform';
            document.getElementById('platform-cancel-btn').style.display = 'none';
        }

        function changeOwnPasswordPrompt() {
            Swal.fire({
                title: 'Change Password',
                html:
                    '<input id="swal-current-password" class="swal2-input" type="password" placeholder="Current Password">' +
                    '<input id="swal-new-password" class="swal2-input" type="password" placeholder="New Password">',
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Change Password',
                showLoaderOnConfirm: true,
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                preConfirm: () => {
                    const currentPassword = document.getElementById('swal-current-password').value;
                    const newPassword = document.getElementById('swal-new-password').value;
                    if (!currentPassword || !newPassword) {
                        Swal.showValidationMessage('Both fields are required');
                        return false;
                    }
                    const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
                    const rootPath = basePath.replace(/\/(admin|counter|kot)$/, '');
                    return fetch(rootPath + '/user/change-password', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            current_password: currentPassword,
                            new_password: newPassword
                        })
                    })
                    .then(response => {
                        return response.json().then(data => {
                            if (!response.ok) {
                                throw new Error(data.error || response.statusText);
                            }
                            return data;
                        });
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error.message || error}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Your password has been successfully changed.',
                        icon: 'success',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                }
            });
        }

        function openSandsModal() {
            document.getElementById('sands-modal').style.display = 'flex';
        }

        function closeSandsModal() {
            document.getElementById('sands-modal').style.display = 'none';
        }

        function showTakeawayQr() {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/(admin|counter|kot)$/, '');
            const takeawayUrl = protocol + '//' + host + rootPath + '/takeaway';
            
            const qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(takeawayUrl);
            
            Swal.fire({
                title: '🛍️ Take Away Menu Link',
                html: `
                    <div style="margin: 15px 0;">
                        <img src="${qrImageUrl}" alt="Take Away QR Code" style="width: 220px; height: 220px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 4px solid white;">
                        <p style="font-size: 13px; margin-top: 15px; color: var(--text-muted);">Customers can scan this QR code to access the take-away menu and place an order.</p>
                        <div style="background: rgba(0,0,0,0.05); padding: 8px 12px; border-radius: 8px; font-size: 12px; font-family: monospace; word-break: break-all; color: var(--text-color); border: 1px solid var(--card-border); margin-top: 10px;">
                            ${takeawayUrl}
                        </div>
                        <div style="margin-top: 16px; display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                            <button type="button" onclick="downloadQrDirectly('${takeawayUrl}', 'TakeAway_Menu_QR.png', '1000x1000')" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(245,158,11,0.3);">
                                <span>📥 Download High-Res (1000x1000)</span>
                            </button>
                            <button type="button" onclick="printQrPoster('${takeawayUrl}', '🛍️ Take Away Ordering', 'Scan with phone camera to order take away')" style="background: rgba(255,255,255,0.08); border: 1px solid var(--card-border, rgba(255,255,255,0.1)); color: var(--text-color, #f3f4f6); padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <span>🖨️ Print Standee</span>
                            </button>
                        </div>
                    </div>
                `,
                showConfirmButton: true,
                confirmButtonText: 'Done',
                confirmButtonColor: '#6366f1',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            });
        }

        function downloadQrDirectly(url, filename, size = '1000x1000') {
            const downloadUrl = '/download_qr.php?data=' + encodeURIComponent(url) + '&size=' + encodeURIComponent(size) + '&filename=' + encodeURIComponent(filename);
            let iframe = document.getElementById('download-iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'download-iframe';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }
            iframe.src = downloadUrl;
        }

        function printQrPoster(url, title, subtitle) {
            const qr1000 = 'https://api.qrserver.com/v1/create-qr-code/?size=1000x1000&format=png&margin=10&data=' + encodeURIComponent(url);
            const restName = '<?= addslashes(htmlspecialchars($settings['restaurant_name'] ?? 'Restaurant')) ?>';
            const logoPath = '<?= !empty($settings['logo_path']) ? '/' . ltrim(addslashes(htmlspecialchars($settings['logo_path'])), '/') : '' ?>';
            const logoHtml = logoPath ? '<img src="' + logoPath + '" class="logo-img">' : '';

            const printWin = window.open('', '_blank', 'width=700,height=900');
            if (!printWin) {
                alert('Please allow popups to print the QR poster.');
                return;
            }

            printWin.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${title} - ${restName}</title>
                    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
                    <style>
                        @page { size: auto; margin: 12mm; }
                        * { box-sizing: border-box; }
                        body {
                            font-family: 'Outfit', sans-serif;
                            text-align: center;
                            color: #111827;
                            background: #ffffff;
                            margin: 0;
                            padding: 20px;
                        }
                        .poster-card {
                            max-width: 480px;
                            margin: 0 auto;
                            border: 3px solid #111827;
                            border-radius: 28px;
                            padding: 35px 25px;
                            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
                        }
                        .logo-img { max-height: 55px; margin-bottom: 12px; object-fit: contain; }
                        .restaurant-title { font-size: 26px; font-weight: 800; color: #111827; letter-spacing: -0.5px; margin-bottom: 6px; }
                        .poster-badge {
                            display: inline-block;
                            background: #6366f1;
                            color: white;
                            font-size: 15px;
                            font-weight: 700;
                            padding: 7px 20px;
                            border-radius: 20px;
                            margin: 10px 0 20px;
                            letter-spacing: 0.3px;
                        }
                        .qr-frame {
                            background: #ffffff;
                            padding: 16px;
                            display: inline-block;
                            border-radius: 22px;
                            border: 2px solid #e5e7eb;
                            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
                        }
                        .qr-frame img { width: 300px; height: 300px; display: block; border-radius: 8px; }
                        .scan-note { font-size: 16px; font-weight: 700; color: #374151; margin-top: 22px; line-height: 1.4; }
                        .scan-subnote { font-size: 13px; color: #6b7280; margin-top: 6px; }
                        .url-box {
                            margin-top: 16px;
                            background: #f3f4f6;
                            padding: 10px 16px;
                            border-radius: 12px;
                            font-family: monospace;
                            font-size: 13px;
                            color: #4b5563;
                            word-break: break-all;
                            border: 1px solid #e5e7eb;
                        }
                        .no-print-bar {
                            margin-bottom: 20px;
                            display: flex;
                            justify-content: center;
                            gap: 10px;
                        }
                        .btn-print-action {
                            background: #111827;
                            color: white;
                            border: none;
                            padding: 10px 22px;
                            border-radius: 10px;
                            font-family: inherit;
                            font-weight: 700;
                            font-size: 14px;
                            cursor: pointer;
                        }
                        @media print {
                            body { padding: 0; }
                            .poster-card { box-shadow: none; border-color: #000; }
                            .no-print-bar { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="no-print-bar">
                        <button class="btn-print-action" onclick="window.print()">🖨️ Print Now</button>
                    </div>
                    <div class="poster-card">
                        ${logoHtml}
                        <div class="restaurant-title">${restName}</div>
                        <div class="poster-badge">${title}</div>
                        <div>
                            <div class="qr-frame">
                                <img src="${qr1000}" alt="QR Code" onload="setTimeout(() => window.print(), 350)">
                            </div>
                        </div>
                        <div class="scan-note">${subtitle}</div>
                        <div class="scan-subnote">Open your phone camera & scan to start</div>
                        <div class="url-box">${url}</div>
                    </div>
                </body>
                </html>
            `);
            printWin.document.close();
        }

        function togglePrinterModeFields() {
            const mode = document.getElementById('printer_mode_select')?.value || 'network';
            const ipsSection = document.getElementById('direct_network_ips_section');
            const notice = document.getElementById('browser_mode_notice');
            if (mode === 'browser') {
                if (ipsSection) ipsSection.style.display = 'none';
                if (notice) notice.style.display = 'block';
            } else {
                if (ipsSection) ipsSection.style.display = 'block';
                if (notice) notice.style.display = 'none';
            }
        }

        // Initialize toggle on load
        document.addEventListener('DOMContentLoaded', function() {
            togglePrinterModeFields();
        });

        function testNetworkPrinter(type = 'kot') {
            let ip, port, printerName, btnId;
            if (type === 'billing') {
                ip = document.getElementById('billing_printer_ip_input')?.value || '192.168.8.101';
                port = document.getElementById('billing_printer_port_input')?.value || '9100';
                printerName = 'Billing Printer';
                btnId = 'btn-test-billing-printer';
            } else {
                ip = document.getElementById('kot_printer_ip_input')?.value || '192.168.8.101';
                port = document.getElementById('kot_printer_port_input')?.value || '9100';
                printerName = 'KOT Printer';
                btnId = 'btn-test-kot-printer';
            }
            const btn = document.getElementById(btnId) || document.getElementById('btn-test-printer');
            const resultBox = document.getElementById('printer-test-result');

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '⏳ Testing...';
            }

            if (resultBox) {
                resultBox.style.display = 'block';
                resultBox.style.background = 'rgba(99, 102, 241, 0.1)';
                resultBox.style.color = '#818cf8';
                resultBox.style.border = '1px solid rgba(99, 102, 241, 0.3)';
                resultBox.innerHTML = `Attempting ESC/POS socket connection for <b>${printerName}</b> to <b>${ip}:${port}</b>...`;
            }

            fetch('/admin/printer/test', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ printer_ip: ip, printer_port: port })
            })
            .then(res => res.json())
            .then(data => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = (type === 'billing') ? '⚡ Test Bill Print' : '⚡ Test KOT Print';
                }
                if (data.success) {
                    if (resultBox) {
                        resultBox.style.background = 'rgba(16, 185, 129, 0.15)';
                        resultBox.style.color = '#10b981';
                        resultBox.style.border = '1px solid #10b981';
                        resultBox.innerHTML = `✅ <b>Success!</b> Test slip sent to <b>${printerName}</b> at <b>${ip}:${port}</b> (${data.bytes} bytes transmitted).`;
                    }
                    Swal.fire({
                        icon: 'success',
                        title: `${printerName} Connected!`,
                        text: `Test receipt was successfully sent to ${printerName} at ${ip}:${port}. Check your printer.`,
                        confirmButtonColor: '#10b981'
                    });
                } else {
                    const isCloud = window.location.hostname !== 'localhost' && !window.location.hostname.startsWith('192.168.');
                    if (resultBox) {
                        resultBox.style.background = 'rgba(239, 68, 68, 0.15)';
                        resultBox.style.color = '#ef4444';
                        resultBox.style.border = '1px solid #ef4444';
                        resultBox.innerHTML = `❌ <b>Socket Notice (${printerName}):</b> ${data.error || 'Connection timed out'}`;
                    }
                    
                    let helpHtml = `<p style="font-size: 14px;">Could not connect to ${printerName} at <b>${ip}:${port}</b> from server.</p>`;
                    if (isCloud) {
                        helpHtml += `<div style="text-align: left; background: rgba(99, 102, 241, 0.08); padding: 12px; border-radius: 8px; font-size: 12px; margin-top: 10px; color: var(--text-color);">
                            <b>💡 Cloud Server & Local Printer Note:</b><br>
                            Since this system is hosted on the cloud (<code>${window.location.hostname}</code>), the cloud server cannot reach your private local Wi-Fi IP (<code>${ip}</code>) directly.<br><br>
                            <b>To print in the restaurant:</b><br>
                            1. Ensure your server is local or use the <b>SaNDS Printer Driver</b> / <b>RawBT Print Service</b> on your Android Tablet.<br>
                            2. Print jobs will be received by your local device on the same Wi-Fi subnet!
                        </div>`;
                    } else {
                        helpHtml += `<p style="font-size: 12px; color: #ef4444;">${data.error || 'Socket connection failed'}</p><p style="font-size: 12px; color: #6b7280;">Ensure the ${printerName} is powered ON and assigned IP ${ip}.</p>`;
                    }

                    Swal.fire({
                        icon: isCloud ? 'info' : 'error',
                        title: `${printerName} Connection Notice`,
                        html: helpHtml,
                        confirmButtonColor: '#6366f1',
                        confirmButtonText: 'Understood'
                    });
                }
            })
            .catch(err => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = (type === 'billing') ? '⚡ Test Bill Print' : '⚡ Test KOT Print';
                }
                if (resultBox) {
                    resultBox.style.background = 'rgba(239, 68, 68, 0.15)';
                    resultBox.style.color = '#ef4444';
                    resultBox.style.border = '1px solid #ef4444';
                    resultBox.innerHTML = `❌ <b>Request Error:</b> ${err.message}`;
                }
            });
        }

        // Auto-initialize Ladda on all submit buttons
        document.querySelectorAll('form button[type="submit"]').forEach(function(btn) {
            if (!btn.classList.contains('ladda-button')) {
                btn.classList.add('ladda-button');
            }
            if (!btn.getAttribute('data-style')) {
                btn.setAttribute('data-style', 'expand-right');
            }
            if (!btn.querySelector('.ladda-label')) {
                var label = document.createElement('span');
                label.className = 'ladda-label';
                label.innerHTML = btn.innerHTML;
                btn.innerHTML = '';
                btn.appendChild(label);
            }
        });

        document.querySelectorAll('form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                // If it is a confirm-delete form, only start Ladda after user confirms
                if (form.classList.contains('confirm-delete') || form.classList.contains('confirm-action')) {
                    // Let the SweetAlert2 handler deal with it
                    return;
                }
                var btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    var l = Ladda.create(btn);
                    l.start();
                }
            });
        });

        // Superadmin Data Management Actions
        function confirmClearTransactions() {
            Swal.fire({
                title: '🧹 Wipe All Transaction Data?',
                html: `
                    <div style="text-align: left; font-size: 13.5px; line-height: 1.5; color: var(--text-color);">
                        <p style="color: #ef4444; font-weight: 700; margin-bottom: 10px;">⚠️ This action is IRREVERSIBLE.</p>
                        <p>This will permanently delete:</p>
                        <ul style="margin: 8px 0 12px 20px; color: var(--text-muted);">
                            <li>All Customer & Dine-In Orders</li>
                            <li>All KOT Tickets & Kitchen Items</li>
                            <li>All Invoices, Bills & Payment Records</li>
                            <li>All Counter Cash Shift Sessions</li>
                            <li>All Raw Material Inventory Consumption Logs</li>
                        </ul>
                        <p style="background: rgba(16, 185, 129, 0.1); border-left: 3px solid #10b981; padding: 8px 12px; border-radius: 6px; font-size: 12.5px; color: #10b981;">
                            ✅ <b>Preserved:</b> Users & Logins, Menu Categories, Products & Prices, Dining Tables, Settings & Recipes will remain 100% intact.
                        </p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Wipe All Transactions',
                cancelButtonText: 'Cancel',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch('/admin/clear-transactions', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.error || 'Failed to clear transactions');
                        }
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Request failed: ${err.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        title: 'Cleaned Successfully!',
                        text: result.value.message,
                        icon: 'success',
                        confirmButtonColor: '#6366f1',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        }

        function confirmGenerateDemoData() {
            Swal.fire({
                title: '🌱 Seed Master Demo Data?',
                html: `
                    <div style="text-align: left; font-size: 13.5px; line-height: 1.5; color: var(--text-color);">
                        <p>This will generate a complete restaurant demo environment with:</p>
                        <ul style="margin: 8px 0 12px 20px; color: var(--text-muted);">
                            <li>6 Gourmet Categories & 27 Delicious Dishes</li>
                            <li>Raw Ingredients, Suppliers & Recipe BOMs</li>
                            <li>35+ Realistic Paid Bills across the last 7 days (for Reports & Charts)</li>
                            <li>Active live test orders on Table 3, Table 7, and Talabat</li>
                            <li>Cash Drawer shift sessions</li>
                        </ul>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Seed Demo Data',
                cancelButtonText: 'Cancel',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch('/admin/generate-demo-data', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.error || 'Failed to seed demo data');
                        }
                        return data;
                    })
                    .catch(err => {
                        Swal.showValidationMessage(`Request failed: ${err.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        title: 'Demo Data Seeded!',
                        text: result.value.message,
                        icon: 'success',
                        confirmButtonColor: '#6366f1',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Ladda/1.0.6/spin.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Ladda/1.0.6/ladda.min.js"></script>
</body>
</html>
