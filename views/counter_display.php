<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script>
        const _cur = '<?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?>'.toUpperCase().trim();
        window.PRICE_DECIMALS = ['BHD', 'KWD', 'OMR', 'IQD', 'JOD', 'TND', 'LYD'].includes(_cur) ? 3 : 2;
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Counter | <?= htmlspecialchars($settings['restaurant_name']) ?></title>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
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
            --billing-blue: #3b82f6;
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

        body.light-theme .nav-link {
            color: #4b5563;
        }

        body.light-theme .nav-link:hover, body.light-theme .nav-link.active {
            color: #111827;
        }

        body.light-theme th {
            color: #4b5563;
            border-bottom-color: rgba(0, 0, 0, 0.08);
        }

        body.light-theme td {
            border-bottom-color: rgba(0, 0, 0, 0.05);
        }

        body.light-theme .empty-state {
            border-color: rgba(0, 0, 0, 0.08);
            color: #6b7280;
        }

        body.light-theme .btn-print {
            background: rgba(0, 0, 0, 0.03);
            border-color: rgba(0, 0, 0, 0.08);
            color: #1f2937;
        }

        body.light-theme .btn-print:hover {
            background: rgba(0, 0, 0, 0.06);
        }

        body.light-theme .modal-content {
            background: #ffffff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        body.light-theme .pay-method-btn {
            background: rgba(0,0,0,0.02);
            color: #1f2937;
        }

        body.light-theme .pay-method-btn:hover {
            background: rgba(0,0,0,0.05);
        }

        body.light-theme .pay-method-btn.selected {
            background: var(--primary-grad);
            color: #ffffff;
        }

        body.light-theme .modal-close {
            color: #6b7280;
        }

        body.light-theme .modal-close:hover {
            color: #1f2937;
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
            padding-bottom: 50px;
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

        .header-dropdown {
            position: relative;
            display: inline-block;
        }

        .header-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            background: transparent;
            border: none;
            font-family: inherit;
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 500;
            padding: 4px 6px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .header-dropdown-btn:hover {
            color: var(--text-color);
            background: rgba(255, 255, 255, 0.05);
        }

        .header-dropdown-content {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 200px;
            background: #111827;
            border: 1px solid var(--card-border);
            border-radius: 14px;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.45);
            z-index: 1000;
            padding: 8px 0;
            backdrop-filter: blur(12px);
            animation: fadeInDrop 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInDrop {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header-dropdown.open .header-dropdown-content {
            display: block;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 18px;
            color: var(--text-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            padding-left: 22px;
        }

        body.light-theme .header-dropdown-content {
            background: #ffffff;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.12);
            border-color: rgba(0, 0, 0, 0.08);
        }

        body.light-theme .header-dropdown-btn {
            color: #4b5563;
        }

        body.light-theme .header-dropdown-btn:hover {
            color: #111827;
            background: rgba(0, 0, 0, 0.04);
        }

        body.light-theme .dropdown-item {
            color: #374151;
        }

        body.light-theme .dropdown-item:hover {
            background: rgba(0, 0, 0, 0.04);
            color: #111827;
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .screen-title {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .live-indicator {
            font-size: 13px;
            font-weight: 600;
            background: rgba(59, 130, 246, 0.1);
            color: var(--billing-blue);
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: var(--billing-blue);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.9); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(0.9); opacity: 0.5; }
        }

        .panel-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        /* Bills Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            font-size: 13px;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--card-border);
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid var(--card-border);
            font-size: 15px;
        }

        .table-badge {
            font-size: 18px;
            font-weight: 800;
            background: var(--primary-grad);
            color: white;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
        }

        .price-text {
            font-family: monospace;
            font-weight: 600;
        }

        .btn-action {
            padding: 8px 16px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-print {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            margin-right: 8px;
        }

        .btn-print:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-pay {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--accent-green);
        }

        .btn-pay:hover {
            background: var(--accent-green);
            color: white;
        }

        .btn-view-items {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: var(--billing-blue);
            margin-right: 8px;
        }

        .btn-view-items:hover {
            background: var(--billing-blue);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--text-muted);
        }

        /* Modal Payment Select */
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
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }

        .payment-methods-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(85px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }

        .pay-method-btn {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            padding: 15px 10px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            font-family: inherit;
            font-weight: 600;
            font-size: 13px;
        }

        .pay-method-btn:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: #a855f7;
        }

        .pay-method-btn.selected {
            background: var(--primary-grad);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
        }

        .btn-pay-confirm {
            width: 100%;
            background: var(--primary-grad);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 12px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            margin-top: 15px;
            font-family: inherit;
            font-weight: 600;
            font-size: 14px;
        }

        .modal-close:hover {
            color: var(--text-color);
        }

        .discount-input {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            padding: 8px 12px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            width: 100%;
            outline: none;
            transition: border-color 0.3s;
        }

        .discount-input:focus {
            border-color: #a855f7;
        }

        body.light-theme .discount-input {
            background: rgba(0, 0, 0, 0.03);
            color: #1f2937;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .panel-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-color);
            margin-bottom: 15px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            display: block;
            margin-bottom: 6px;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            padding: 8px 12px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .form-input:focus {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.06);
        }

        body.light-theme .form-input {
            background: rgba(0, 0, 0, 0.03);
            color: #1f2937;
            border-color: rgba(0, 0, 0, 0.12);
        }

        body.light-theme .form-input:focus {
            background: #ffffff;
            border-color: #6366f1;
        }

        .btn-primary {
            background: var(--primary-grad);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-primary:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--card-border);
            color: var(--text-color);
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        body.light-theme .btn-secondary {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: #1f2937;
        }

        body.light-theme .btn-secondary:hover {
            background: #e5e7eb;
        }

        .dataTables_wrapper {
            color: var(--text-color) !important;
            margin-top: 15px;
        }
        
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--card-border);
            padding: 8px 12px;
            border-radius: 8px;
            color: var(--text-color);
            outline: none;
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

        /* Engaged Tables Sidebar Styles */
        .counter-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 30px;
            align-items: start;
        }

        .engaged-table-card {
            background: rgba(255, 255, 255, 0.02) ;
            border: 1px solid var(--card-border) ;
            border-radius: 12px ;
            padding: 12px ;
            cursor: pointer ;
            transition: all 0.2s ;
            display: flex ;
            flex-direction: column ;
            gap: 4px ;
        }

        .engaged-table-card:hover {
            background: rgba(255, 255, 255, 0.05) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
            transform: translateY(-1px);
        }

        body.light-theme .engaged-table-card {
            background: rgba(0, 0, 0, 0.02) !important;
        }

        body.light-theme .engaged-table-card:hover {
            background: rgba(0, 0, 0, 0.04) !important;
        }

        .engaged-table-subbill {
            display: flex ;
            justify-content: space-between ;
            align-items: center ;
            font-size: 11px ;
            color: var(--text-muted) ;
            padding: 6px 8px ;
            background: rgba(255, 255, 255, 0.02) ;
            border: 1px solid var(--card-border) ;
            border-radius: 6px ;
            margin-top: 4px ;
            cursor: pointer ;
            transition: background 0.2s ;
        }

        .engaged-table-subbill:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            color: var(--text-color) !important;
        }

        body.light-theme .engaged-table-subbill {
            background: rgba(0, 0, 0, 0.01) !important;
        }

        body.light-theme .engaged-table-subbill:hover {
            background: rgba(0, 0, 0, 0.03) !important;
        }

        @media (min-width: 1200px) {
            .container {
                max-width: 1400px !important;
            }
        }

        @media (max-width: 900px) {
            .counter-layout {
                grid-template-columns: 1fr !important;
            }
        }

        /* Select2 Premium Theme Customization */
        .select2-container {
            flex: 1;
            width: auto !important;
            min-width: 200px;
        }
        .select2-container--default .select2-selection--single {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--card-border);
            border-radius: 8px;
            height: 38px;
            display: flex;
            align-items: center;
            outline: none;
            transition: border-color 0.3s;
        }
        .select2-container--default .select2-selection--single:focus,
        .select2-container--active .select2-selection--single {
            border-color: #a855f7 !important;
        }
        body.light-theme .select2-container--default .select2-selection--single {
            background-color: rgba(0, 0, 0, 0.03);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--text-color) !important;
            padding-left: 12px;
            font-family: inherit;
            font-size: 13px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
        .select2-dropdown {
            background-color: #111827 !important;
            border: 1px solid var(--card-border) !important;
            border-radius: 8px;
            color: var(--text-color) !important;
            z-index: 10000;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            font-family: 'Outfit', sans-serif;
        }
        body.light-theme .select2-dropdown {
            background-color: #ffffff !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--card-border) !important;
            border-radius: 6px;
            color: var(--text-color) !important;
            padding: 8px !important;
            outline: none;
        }
        body.light-theme .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: rgba(0, 0, 0, 0.03) !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: var(--primary-grad) !important;
            color: white !important;
        }
        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: rgba(99, 102, 241, 0.2) !important;
            color: var(--text-color) !important;
        }
        .select2-container--default .select2-results__option {
            padding: 8px 12px;
            font-size: 13px;
            color: var(--text-color);
        }
    </style>
</head>
<body>
    <script>
        // Apply theme immediately on load to prevent flash of theme mismatch
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.add('light-theme');
        }

        // Page Zoom scaling
        let pageZoom = parseFloat(localStorage.getItem('counter_zoom')) || 1.0;
        function applyPageZoom(z) {
            pageZoom = Math.min(1.5, Math.max(0.5, Math.round(z * 100) / 100));
            localStorage.setItem('counter_zoom', pageZoom);
            document.body.style.zoom = pageZoom;
            const txt = document.getElementById('page-zoom-text');
            if (txt) txt.textContent = Math.round(pageZoom * 100) + '%';
        }
        function adjustPageZoom(delta) { applyPageZoom(pageZoom + delta); }
        function resetPageZoom() { applyPageZoom(1.0); }
        document.addEventListener('DOMContentLoaded', () => { applyPageZoom(pageZoom); });

        function toggleTheme() {
            if (document.body.classList.contains('light-theme')) {
                document.body.classList.remove('light-theme');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.add('light-theme');
                localStorage.setItem('theme', 'light');
            }
        }
    </script>
    <header>
        <div class="header-logo">
            <?php if (!empty($settings['logo_path'])): ?>
                <img src="/<?= ltrim(htmlspecialchars($settings['logo_path']), '/') ?>" alt="Logo" style="height: 32px; object-fit: contain; border-radius: 4px;">
            <?php endif; ?>
            <span class="header-title"><?= htmlspecialchars($settings['restaurant_name']) ?> | Cashier</span>
        </div>
        <div class="header-nav">
            <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                <a href="admin" class="nav-link">Admin Dashboard</a>
                <a href="kot" class="nav-link">KOT Monitor</a>
            <?php endif; ?>
            <?php if (($_SESSION['user_role'] ?? '') === 'counter' && !$pendingApproval): ?>
                <button onclick="openCloseCounterModal()" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--accent-red); padding: 6px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; margin-right: 10px; transition: all 0.3s;">🔒 Close Counter</button>
            <?php endif; ?>
            <a href="counter/pos" class="nav-link" style="background: var(--primary-grad); color: white !important; font-weight: 700; border-radius: 10px; padding: 7px 15px; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35); display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">🛒 New Order (POS)</a>
            <button type="button" onclick="openPettyCashWindow()" class="nav-link" style="background: rgba(16,185,129,0.14); color: #10b981 !important; border: 1px solid rgba(16,185,129,0.35); border-radius: 10px; padding: 7px 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">💵 Petty Cash</button>
            <a href="counter" class="nav-link active">💳 Billing Counter</a>
            
            <!-- QR & Other Sub Menu -->
            <div class="header-dropdown" id="qr-tools-dropdown">
                <button type="button" class="header-dropdown-btn" onclick="toggleQrDropdown(event)">
                    <span>📱 QR & Other</span>
                    <span style="font-size: 10px; transition: transform 0.2s;" id="qr-dropdown-arrow">▼</span>
                </button>
                <div class="header-dropdown-content" id="qr-dropdown-menu">
                    <a href="javascript:void(0)" onclick="showEngagedTablesModal(); closeQrDropdown();" class="dropdown-item">🍽️ Table Status</a>
                    <a href="javascript:void(0)" onclick="showWaiterLoginQr(); closeQrDropdown();" class="dropdown-item">📱 Waiter QR</a>
                    <a href="javascript:void(0)" onclick="showTakeawayQr(); closeQrDropdown();" class="dropdown-item" style="color: #f59e0b;">🛍️ Take Away QR</a>
                    <a href="javascript:void(0)" onclick="showOnlineOrderModal(); closeQrDropdown();" class="dropdown-item" style="color: #10b981;">🌐 Online Order</a>
                    <a href="javascript:void(0)" onclick="showDeliveryDriverQr(); closeQrDropdown();" class="dropdown-item" style="color: #06b6d4;">🚴 Delivery Driver QR</a>
                    <a href="javascript:void(0)" onclick="openDriverHandoverModal(); closeQrDropdown();" class="dropdown-item" style="color: #f59e0b;">💵 Driver COD Handover</a>
                    <a href="javascript:void(0)" onclick="openDriverPerformanceModal(); closeQrDropdown();" class="dropdown-item" style="color: #a855f7;">📊 Delivery Drivers Report</a>
                </div>
            </div>

            <div style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); border-radius: 20px; padding: 2px 4px; gap: 3px; margin-right: 6px;">
                <button type="button" onclick="adjustPageZoom(-0.05)" title="Zoom Out (−)" style="width: 24px; height: 24px; border-radius: 50%; background: rgba(255,255,255,0.1); border: none; color: var(--text-color); font-size: 14px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center;">−</button>
                <span id="page-zoom-text" onclick="resetPageZoom()" title="Click to Reset 100%" style="font-size: 11px; font-family: monospace; color: var(--text-muted); cursor: pointer; padding: 0 4px; font-weight: 600;">100%</span>
                <button type="button" onclick="adjustPageZoom(+0.05)" title="Zoom In (+)" style="width: 24px; height: 24px; border-radius: 50%; background: rgba(255,255,255,0.1); border: none; color: var(--text-color); font-size: 14px; font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center;">+</button>
            </div>
            <button type="button" onclick="changeOwnPasswordPrompt()" title="Change Password" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); cursor: pointer; font-size: 15px; width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle; margin-right: 6px; transition: all 0.3s;">🔑</button>
            <button type="button" onclick="toggleTheme()" title="Toggle Dark/Light Theme" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); cursor: pointer; font-size: 15px; width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; vertical-align: middle; margin-right: 6px; transition: all 0.3s;">🌓</button>
            <a href="logout" class="btn-logout" title="Logout" style="width: 34px; height: 34px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 15px;">🚪</a>
        </div>
    </header>

    <!-- Close Counter Modal -->
    <div id="close-counter-modal" class="modal">
        <div class="modal-content" style="max-width: 500px; text-align: left;">
            <h3 style="text-align: center; margin-bottom: 5px;">🔒 Close Counter Shift</h3>
            <p style="color: var(--text-muted); font-size:13px; text-align: center; margin-bottom: 20px;">Enter the physical amounts you collected during this shift. Admin will verify and approve.</p>

            <!-- Shift Period Selection -->
            <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 14px; padding: 15px; margin-bottom: 15px;">
                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 8px;">Shift Date/Time Bounds</div>
                <div style="display: flex; gap: 10px; margin-bottom: 8px;">
                    <div style="flex: 1;">
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display:block; margin-bottom:4px;">Shift Start</label>
                        <input type="datetime-local" id="close-start-time" class="discount-input" style="font-size: 12px; padding: 6px 10px;" onchange="refreshCloseModalTotals()">
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display:block; margin-bottom:4px;">Shift End</label>
                        <input type="datetime-local" id="close-end-time" class="discount-input" style="font-size: 12px; padding: 6px 10px;" onchange="refreshCloseModalTotals()">
                    </div>
                </div>
            </div>

            <!-- System-calculated totals display -->
            <div style="background: rgba(99,102,241,0.05); border: 1px solid rgba(99,102,241,0.1); border-radius: 14px; padding: 15px; margin-bottom: 20px;">
                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 8px;">System Calculated Totals (This Shift)</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 13px;">
                    <div>💵 Cash: <strong id="sys-cash-total" style="color:var(--accent-green);">0.000</strong></div>
                    <div>💳 Card: <strong id="sys-card-total" style="color:#60a5fa;">0.000</strong></div>
                    <div>📱 QR: <strong id="sys-qr-total" style="color:var(--accent-orange);">0.000</strong></div>
                    <div>💰 Total: <strong id="sys-grand-total" style="color:#c084fc;">0.000</strong></div>
                </div>
            </div>

            <!-- Online Orders Summary (This Shift) -->
            <div id="close-online-summary-box" style="background: rgba(244,114,182,0.06); border: 1px dashed rgba(244,114,182,0.25); border-radius: 14px; padding: 12px 15px; margin-bottom: 20px;">
                <div style="font-size: 11px; text-transform: uppercase; color: #f472b6; font-weight: 700; margin-bottom: 8px;">🌐 Online Orders Summary (This Shift)</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12.5px;">
                    <div>📦 Orders: <strong id="sys-online-orders" style="color:var(--text-color);">0</strong></div>
                    <div>🏷️ Discounts: <strong id="sys-online-discounts" style="color:#ef4444;">0.000</strong></div>
                    <div>💼 Fees (Serv+Del): <strong id="sys-online-fees" style="color:#38bdf8;">0.000</strong></div>
                    <div>💰 Total Sales: <strong id="sys-online-total" style="color:var(--accent-green);">0.000</strong></div>
                </div>
            </div>

            <!-- Cashier declares physical amounts -->
            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">Cash Collected (Physical Count)</label>
                <input type="number" id="close-cash" class="discount-input" step="0.001" min="0" value="0" placeholder="0.000">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">Card Collected</label>
                <input type="number" id="close-card" class="discount-input" step="0.001" min="0" value="0" placeholder="0.000">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">QR Collected</label>
                <input type="number" id="close-qr" class="discount-input" step="0.001" min="0" value="0" placeholder="0.000">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 6px;">Notes (Optional)</label>
                <textarea id="close-notes" class="discount-input" rows="2" placeholder="e.g. Short by 0.500 due to change issue"></textarea>
            </div>

            <button onclick="submitCloseCounter()" class="btn-pay-confirm" style="margin-top: 10px;">Submit Close Request</button>
            <br>
            <button onclick="document.getElementById('close-counter-modal').style.display='none'" class="modal-close">Cancel</button>
        </div>
    </div>


    <?php
        $counterShiftCfg = getShopShiftConfig($settings);
        $counterShiftWin = getShopShiftWindow('today', $settings);
        $counterShiftStartDate = $counterShiftWin['start_date'];
        $counterShiftEndDate = $counterShiftWin['end_date'];
        $counterBizDate = getShopBusinessDate($settings);
        $counterTodayDate = date('Y-m-d');
        $counterSummaryStartDefault = (($_SESSION['user_role'] ?? '') === 'admin') ? $counterBizDate : $counterTodayDate;
    ?>
    <script>
        window.SHOP_SHIFT = <?= json_encode($counterShiftCfg) ?>;
    </script>
    <div class="container">
        <?php if ($pendingApproval): ?>
            <!-- Beautiful Glassmorphic Pending Approval Card -->
            <div class="panel-card" style="text-align: center; max-width: 600px; margin: 80px auto; padding: 40px 30px;">
                <div style="font-size: 64px; margin-bottom: 20px;">⏳</div>
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 15px; background: var(--primary-grad); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Shift Closure Pending Approval</h2>
                <p style="color: var(--text-muted); font-size: 15px; line-height: 1.6; margin-bottom: 30px;">
                    Your request to close the counter is currently awaiting administrator confirmation. 
                    Once approved, your transaction history will reset to 0, allowing you to start your next shift.
                </p>
                <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 16px; padding: 20px; text-align: left; margin-bottom: 30px;">
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 10px; border-bottom: 1px solid var(--card-border); padding-bottom: 5px;">Submitted Details</div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 14px;">
                        <div>💵 Cash: <strong style="color:var(--accent-green);"><?= format_price($activeSession['collected_cash'] ?? 0) ?> <?= htmlspecialchars($settings['currency_code']) ?></strong></div>
                        <div>💳 Card: <strong style="color:#60a5fa;"><?= format_price($activeSession['collected_card'] ?? 0) ?> <?= htmlspecialchars($settings['currency_code']) ?></strong></div>
                        <div>📱 QR: <strong style="color:var(--accent-orange);"><?= format_price($activeSession['collected_qr'] ?? 0) ?> <?= htmlspecialchars($settings['currency_code']) ?></strong></div>
                        <div>💰 Total: <strong style="color:#c084fc;"><?= format_price($activeSession['collected_total'] ?? 0) ?> <?= htmlspecialchars($settings['currency_code']) ?></strong></div>
                    </div>
                    <?php if (!empty($activeSession['cashier_notes'])): ?>
                        <div style="margin-top: 15px; font-size: 13px; color: var(--text-muted); border-top: 1px dashed var(--card-border); padding-top: 10px;">
                            <strong>Notes:</strong> <?= htmlspecialchars($activeSession['cashier_notes']) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <a href="logout" class="btn-logout" style="display: inline-block; padding: 12px 30px; font-size: 15px; border-radius: 12px;">Logout</a>
            </div>
        <?php else: ?>
            <!-- Collection Summary Dashboard -->
            <div class="panel-card" style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; border-bottom: 1px solid var(--card-border); padding-bottom: 14px;">
                    <h2 style="font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        📊 Collection Summary 
                        <span id="summary-user-badge" class="table-badge" style="background: rgba(99, 102, 241, 0.1); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.2); font-size:12px; padding: 3px 10px;">Loading...</span>
                    </h2>
                    <div id="summary-period-badge" style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        📅 <?= $counterShiftStartDate ?> <?= htmlspecialchars($counterShiftCfg['start_time']) ?>:00 → <?= $counterShiftEndDate ?> <?= htmlspecialchars($counterShiftCfg['end_time']) ?>:59
                    </div>
                </div>

                <!-- Summary Quick Shift Presets -->
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 12px; background: rgba(255,255,255,0.02); padding: 9px 12px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-right: 4px;">⚡ Quick Shifts:</span>
                    <button type="button" class="btn-shift-preset-summary active" id="btn-preset-summary-current" onclick="setSummaryShiftPreset('current')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid #6366f1; background: rgba(99,102,241,0.16); color: #6366f1; cursor: pointer;">
                        🌙 Shift (<?= htmlspecialchars($counterShiftCfg['label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset-summary" id="btn-preset-summary-yesterday-shift" onclick="setSummaryShiftPreset('yesterday_shift')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        🌙 Yesterday Shift (<?= htmlspecialchars($counterShiftCfg['label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset-summary" id="btn-preset-summary-today" onclick="setSummaryShiftPreset('today')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        ☀️ Today Full Day
                    </button>
                    <button type="button" class="btn-shift-preset-summary" id="btn-preset-summary-yesterday" onclick="setSummaryShiftPreset('yesterday')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        📅 Yesterday Full Day
                    </button>
                </div>

                <!-- Summary Custom Shift Date & Time Filter Row -->
                <div style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 18px; background: rgba(255,255,255,0.01); padding: 12px 14px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Date</label>
                        <input type="date" id="summary-start-date" class="form-input" style="width: 146px; padding: 8px 10px; font-size: 13px; margin-bottom: 0;" value="<?= $counterShiftStartDate ?>" onchange="setSummaryShiftPreset('custom')">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Time</label>
                        <input type="time" id="summary-start-time" class="form-input" style="width: 136px; min-width: 130px; padding: 8px 10px; font-size: 13px; margin-bottom: 0;" value="<?= htmlspecialchars($counterShiftCfg['start_time']) ?>" onchange="setSummaryShiftPreset('custom')">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Date</label>
                        <input type="date" id="summary-end-date" class="form-input" style="width: 146px; padding: 8px 10px; font-size: 13px; margin-bottom: 0;" value="<?= $counterShiftEndDate ?>" onchange="setSummaryShiftPreset('custom')">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Time</label>
                        <input type="time" id="summary-end-time" class="form-input" style="width: 136px; min-width: 130px; padding: 8px 10px; font-size: 13px; margin-bottom: 0;" value="<?= htmlspecialchars($counterShiftCfg['end_time']) ?>" onchange="setSummaryShiftPreset('custom')">
                    </div>
                    <button type="button" onclick="setSummaryShiftPreset('custom')" class="btn-primary" style="padding: 9px 20px; font-size: 13px; margin-bottom: 0; font-weight: 700; box-shadow: 0 4px 12px rgba(99,102,241,0.28);">
                        🔍 Filter Shift
                    </button>
                </div>

                <!-- Stats Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
                    <!-- Cash Card -->
                    <div style="background: rgba(16, 185, 129, 0.04); border: 1px solid rgba(16, 185, 129, 0.1); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(16, 185, 129, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">💵</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Cash Payment</div>
                            <div id="summary-cash-total" style="font-size: 18px; font-weight: 800; color: var(--accent-green); margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>

                    <!-- Card Card -->
                    <div style="background: rgba(59, 130, 246, 0.04); border: 1px solid rgba(59, 130, 246, 0.1); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(59, 130, 246, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">💳</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Card Payment</div>
                            <div id="summary-card-total" style="font-size: 18px; font-weight: 800; color: var(--accent-blue); margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>

                    <!-- QR Card -->
                    <div style="background: rgba(245, 158, 11, 0.04); border: 1px solid rgba(245, 158, 11, 0.1); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(245, 158, 11, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">📱</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">QR Pay</div>
                            <div id="summary-qr-total" style="font-size: 18px; font-weight: 800; color: var(--accent-orange); margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>

                    <!-- Online Payment Card -->
                    <div style="background: rgba(236, 72, 153, 0.04); border: 1px solid rgba(236, 72, 153, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(236, 72, 153, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🌐</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Online Payment</div>
                            <div id="summary-online-received-total" style="font-size: 18px; font-weight: 800; color: #f472b6; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>

                    <!-- Total Card -->
                    <div style="background: rgba(168, 85, 247, 0.05); border: 1px solid rgba(168, 85, 247, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(168, 85, 247, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">💰</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Collected</div>
                            <div id="summary-grand-total" style="font-size: 18px; font-weight: 800; color: #c084fc; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>
                    
                    <!-- Takeaway Total Card -->
                    <div style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(99, 102, 241, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🛍️</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Takeaway (in Total)</div>
                            <div id="summary-takeaway-total" style="font-size: 18px; font-weight: 800; color: #818cf8; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>
                    
                    <!-- Online Orders Total Card -->
                    <div style="background: rgba(236, 72, 153, 0.05); border: 1px solid rgba(236, 72, 153, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(236, 72, 153, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🛵</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Online Platform Sales</div>
                            <div id="summary-online-total" style="font-size: 18px; font-weight: 800; color: #f472b6; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>
                    
                    <!-- Total Refunded Card -->
                    <div style="background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(239, 68, 68, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">❌</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Refunded</div>
                            <div id="summary-refund-total" style="font-size: 18px; font-weight: 800; color: #ef4444; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>

                    <!-- Actual Collected Card -->
                    <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.15); border-radius: 16px; padding: 15px; display: flex; align-items: center; gap: 12px;">
                        <div style="font-size: 24px; background: rgba(16, 185, 129, 0.1); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">✅</div>
                        <div>
                            <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Actual Collected</div>
                            <div id="summary-actual-total" style="font-size: 18px; font-weight: 800; color: #10b981; margin-top: 4px;">0.000 BHD</div>
                        </div>
                    </div>
                </div>

                <!-- Admin Cashier Breakdown Section -->
                <div id="admin-breakdown-container" style="display: none; border-top: 1px dashed var(--card-border); padding-top: 20px; margin-top: 10px;">
                    <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 12px; color: var(--text-color);">Cashier wise breakdown:</h3>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <th style="text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Cashier Name</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Cash Collected</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Card Collected</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">QR Collected</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: #f472b6;">Online Collected</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Total Collected</th>
                                </tr>
                            </thead>
                            <tbody id="breakdown-table-body">
                                <!-- Loaded Dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Online Platforms Breakdown Section -->
                <div id="online-breakdown-container" style="display: none; border-top: 1px dashed var(--card-border); padding-top: 20px; margin-top: 20px;">
                    <h3 style="font-size: 15px; font-weight: 700; margin-bottom: 12px; color: var(--text-color);">🌐 Online Platforms & Deductions Breakdown:</h3>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <th style="text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Platform</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Orders</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Food Sales</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: #a855f7;">Service Fee (+)</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: #38bdf8;">Delivery Fee (+)</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: #ef4444;">Discount (−)</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--accent-orange);">Tax (Incl.)</th>
                                    <th style="text-align: right; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: var(--accent-green);">Total Sales</th>
                                </tr>
                            </thead>
                            <tbody id="online-breakdown-table-body">
                                <!-- Loaded Dynamically -->
                            </tbody>
                            <tfoot id="online-breakdown-table-foot" style="border-top: 2px solid var(--card-border); font-weight: 700;">
                                <!-- Loaded Dynamically -->
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <h1 class="screen-title">
                Pending Guest Bills
                <div class="live-indicator">
                    <span class="live-dot"></span> REALTIME CHECKOUT
                </div>
            </h1>

            <div class="panel-card" style="margin-bottom: 25px;">
                <div id="bills-table-container">
                    <!-- Loaded by AJAX -->
                    <div class="empty-state">
                        <h3>Loading pending billing checkouts...</h3>
                    </div>
                </div>
            </div>

            <!-- Takeaway Delivery & Online Tabs Section -->
            <div style="display: flex; gap: 10px; margin-top: 45px; margin-bottom: 20px; border-bottom: 2px solid var(--card-border); padding-bottom: 10px; overflow-x: auto; white-space: nowrap;">
                <button id="tab-btn-live" onclick="switchTakeawayTab('live')" style="background: transparent; border: none; color: var(--text-color); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; display: flex; align-items: center; gap: 10px;" class="active-tab">
                    🛍️ Takeaway Orders (Live)
                    <div class="live-indicator" style="background: rgba(16, 185, 129, 0.1); color: var(--accent-green); position: relative; top: 0; transform: none; margin-left: 5px;">
                        <span class="live-dot" style="background: var(--accent-green);"></span>
                    </div>
                </button>
                <button id="tab-btn-online-active" onclick="switchTakeawayTab('online-active')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; display: flex; align-items: center; gap: 10px;">
                    🌐 Active Online Orders
                    <div class="live-indicator" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; position: relative; top: 0; transform: none; margin-left: 5px;">
                        <span class="live-dot" style="background: #3b82f6;"></span>
                    </div>
                </button>
                <button id="tab-btn-completed" onclick="switchTakeawayTab('completed')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s;">
                    ✅ Completed Takeaways
                </button>
                <button id="tab-btn-refunds" onclick="switchTakeawayTab('refunds')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    ❌ KOT Cancel List
                    <span id="refund-badge" style="display: none; position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 5px rgba(239, 68, 68, 0.4);">0</span>
                </button>
                <button id="tab-btn-refunded-list" onclick="switchTakeawayTab('refunded-list')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    ✅ Refunded List
                </button>
                <button id="tab-btn-delivery-requests" onclick="switchTakeawayTab('delivery-requests')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    📍 Delivery Requests
                    <span id="deliv-req-badge" style="display: none; position: absolute; top: -5px; right: -5px; background: #0284c7; color: white; border-radius: 50%; padding: 2px 8px; font-size: 12px; font-weight: bold; box-shadow: 0 2px 5px rgba(2, 132, 199, 0.4);">0</span>
                </button>
                <button id="tab-btn-transactions" onclick="switchTakeawayTab('transactions')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    🗂️ All Transactions
                </button>
                <button id="tab-btn-total-collection" onclick="switchTakeawayTab('total-collection')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    💰 Total Collection
                </button>
                <button id="tab-btn-petty-cash" onclick="switchTakeawayTab('petty-cash')" style="background: transparent; border: none; color: var(--text-muted); font-size: 20px; font-weight: 800; cursor: pointer; padding: 10px 20px; border-radius: 12px; transition: all 0.3s; position: relative;">
                    💵 Petty Cash
                </button>
            </div>

            <style>
                .active-tab {
                    background: var(--card-bg) !important;
                    border: 1px solid var(--primary-light) !important;
                    color: var(--primary-light) !important;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                }
            </style>

            <script>
                function switchTakeawayTab(tab) {
                    ['live', 'online-active', 'completed', 'refunds', 'refunded-list', 'transactions', 'delivery-requests', 'total-collection', 'petty-cash'].forEach(t => {
                        const btn = document.getElementById('tab-btn-' + t);
                        if (btn) {
                            btn.classList.remove('active-tab');
                            btn.style.color = 'var(--text-muted)';
                        }
                    });
                    
                    document.getElementById('takeaway-live-section').style.display = 'none';
                    document.getElementById('online-active-section').style.display = 'none';
                    document.getElementById('takeaway-completed-section').style.display = 'none';
                    document.getElementById('takeaway-refunds-section').style.display = 'none';
                    document.getElementById('takeaway-refunded-list-section').style.display = 'none';
                    document.getElementById('takeaway-transactions-section').style.display = 'none';
                    const delivReqSec = document.getElementById('takeaway-delivery-requests-section');
                    if (delivReqSec) delivReqSec.style.display = 'none';
                    const totalCollSec = document.getElementById('takeaway-total-collection-section');
                    if (totalCollSec) totalCollSec.style.display = 'none';
                    const pettyCashSec = document.getElementById('takeaway-petty-cash-section');
                    if (pettyCashSec) pettyCashSec.style.display = 'none';

                    const activeBtn = document.getElementById('tab-btn-' + tab);
                    if (activeBtn) {
                        activeBtn.classList.add('active-tab');
                        activeBtn.style.color = 'var(--primary-light)';
                    }

                    if (tab === 'live') {
                        document.getElementById('takeaway-live-section').style.display = 'block';
                        fetchTakeawayDeliveryQueue(false);
                    } else if (tab === 'delivery-requests') {
                        if (delivReqSec) delivReqSec.style.display = 'block';
                        fetchDeliveryRequests(false);
                    } else if (tab === 'online-active') {
                        document.getElementById('online-active-section').style.display = 'block';
                        fetchActiveOnlineOrders();
                    } else if (tab === 'completed') {
                        document.getElementById('takeaway-completed-section').style.display = 'block';
                        fetchCompletedTakeaways();
                    } else if (tab === 'refunds') {
                        document.getElementById('takeaway-refunds-section').style.display = 'block';
                        fetchPendingRefunds(false);
                    } else if (tab === 'refunded-list') {
                        document.getElementById('takeaway-refunded-list-section').style.display = 'block';
                        fetchRefundedItemsList();
                    } else if (tab === 'transactions') {
                        document.getElementById('takeaway-transactions-section').style.display = 'block';
                        loadCounterTransactionsReport();
                    } else if (tab === 'total-collection') {
                        if (totalCollSec) totalCollSec.style.display = 'block';
                        loadCounterTotalCollectionReport();
                    } else if (tab === 'petty-cash') {
                        if (pettyCashSec) pettyCashSec.style.display = 'block';
                        if (typeof loadInlinePettyCash === 'function') loadInlinePettyCash();
                    }
                }
            </script>

            <!-- Delivery Requests Section -->
            <div id="takeaway-delivery-requests-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <h2 class="panel-title" style="margin: 0;">📍 Delivery Confirmation & Location Requests</h2>
                        <span style="font-size: 12px; color: var(--text-muted);">Orders awaiting customer WhatsApp location or ready to dispatch to Kitchen KOT</span>
                    </div>
                    <button onclick="fetchDeliveryRequests(true)" class="btn-pay" style="padding: 8px 16px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none; cursor: pointer;">🔄 Refresh</button>
                </div>
                <div style="overflow-x: auto;">
                    <table id="delivery-requests-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Token</th>
                                <th style="text-align: left; padding: 12px 10px;">Time</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer</th>
                                <th style="text-align: left; padding: 12px 10px;">Amount & Items</th>
                                <th style="text-align: left; padding: 12px 10px;">Location Status</th>
                                <th style="text-align: right; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="delivery-requests-body">
                            <tr><td colspan="6" style="text-align:center; padding:20px; color:var(--text-muted);">Loading delivery requests...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="takeaway-live-section" class="panel-card" style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">Date:</span>
                        <input type="date" id="takeaway-live-start-date" class="discount-input" style="width: auto;" value="<?= $counterBizDate ?>">
                        <span style="color: var(--text-muted); font-size: 13px;">to</span>
                        <input type="date" id="takeaway-live-end-date" class="discount-input" style="width: auto;" value="<?= $counterTodayDate ?>">
                        <button onclick="fetchTakeawayDeliveryQueue(false)" class="btn-pay" style="padding: 8px 18px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none; font-weight: 700; cursor: pointer;">Search</button>
                        <button onclick="resetTakeawayLiveDates()" class="btn-pay" style="padding: 8px 14px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: rgba(255,255,255,0.06); color: var(--text-muted); border: 1px solid var(--card-border); font-weight: 600; cursor: pointer;">All Dates</button>
                    </div>

                    <div id="takeaway-live-summary" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); padding: 10px 18px; border-radius: 10px; display: flex; gap: 20px; font-size: 13px; align-items: center;">
                        <div><strong style="color:var(--text-muted);">Active Live Orders:</strong> <span id="takeaway-live-count" style="font-weight:700; color:var(--accent-green); font-size:16px;">0</span></div>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table id="takeaway-ready-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Token No</th>
                                <th style="text-align: left; padding: 12px 10px;">Date & Time</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Name</th>
                                <th style="text-align: left; padding: 12px 10px;">Mobile</th>
                                <th style="text-align: left; padding: 12px 10px;">Status</th>
                                <th style="text-align: right; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="takeaway-ready-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="online-active-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="overflow-x: auto;">
                    <table id="online-active-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Token No / Platform ID</th>
                                <th style="text-align: left; padding: 12px 10px;">Platform</th>
                                <th style="text-align: right; padding: 12px 10px;">Amount & Fees</th>
                                <th style="text-align: left; padding: 12px 10px;">Status</th>
                                <th style="text-align: left; padding: 12px 10px;">KOT Status</th>
                                <th style="text-align: right; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="online-active-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="takeaway-completed-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="date" id="takeaway-start-date" class="discount-input" value="<?= $counterBizDate ?>">
                        <span style="color: var(--text-muted); font-size: 13px;">to</span>
                        <input type="date" id="takeaway-end-date" class="discount-input" value="<?= $counterTodayDate ?>">
                        <button onclick="fetchCompletedTakeaways()" class="btn-pay" style="padding: 8px 16px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none;">Search</button>
                    </div>
                    <div id="takeaway-summary-container" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); padding: 10px 15px; border-radius: 8px; display: flex; gap: 15px; font-size: 13px;">
                        <!-- Populated dynamically via AJAX -->
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table id="takeaway-completed-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Date</th>
                                <th style="text-align: left; padding: 12px 10px;">Token No</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Name</th>
                                <th style="text-align: left; padding: 12px 10px;">Mobile</th>
                                <th style="text-align: right; padding: 12px 10px;">Total</th>
                                <th style="text-align: right; padding: 12px 10px;">Payment Method</th>
                            </tr>
                        </thead>
                        <tbody id="takeaway-completed-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="takeaway-refunds-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <span style="font-size: 13px; font-weight: 600; color: var(--text-muted);">Date:</span>
                        <input type="date" id="refunds-live-start-date" class="discount-input" style="width: auto;" value="<?= $counterBizDate ?>">
                        <span style="color: var(--text-muted); font-size: 13px;">to</span>
                        <input type="date" id="refunds-live-end-date" class="discount-input" style="width: auto;" value="<?= $counterTodayDate ?>">
                        <button onclick="fetchPendingRefunds(false)" class="btn-pay" style="padding: 8px 18px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none; font-weight: 700; cursor: pointer;">Search</button>
                        <button onclick="resetRefundsLiveDates()" class="btn-pay" style="padding: 8px 14px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: rgba(255,255,255,0.06); color: var(--text-muted); border: 1px solid var(--card-border); font-weight: 600; cursor: pointer;">All Dates</button>
                    </div>

                    <div id="refunds-live-summary" style="background: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.2); padding: 10px 18px; border-radius: 10px; display: flex; gap: 20px; font-size: 13px; align-items: center;">
                        <div><strong style="color:var(--text-muted);">Pending Cancel Refunds:</strong> <span id="refunds-live-count" style="font-weight:700; color:#ef4444; font-size:16px;">0</span></div>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table id="takeaway-refunds-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Token No</th>
                                <th style="text-align: left; padding: 12px 10px;">Date & Time</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Name</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Mobile</th>
                                <th style="text-align: left; padding: 12px 10px;">Total Refund Amount</th>
                                <th style="text-align: right; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="takeaway-refunds-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="takeaway-refunded-list-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="date" id="refunded-start-date" class="discount-input" value="<?= $counterBizDate ?>">
                        <span style="color: var(--text-muted); font-size: 13px;">to</span>
                        <input type="date" id="refunded-end-date" class="discount-input" value="<?= $counterTodayDate ?>">
                        <button onclick="fetchRefundedItemsList()" class="btn-pay" style="padding: 8px 16px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none;">Search</button>
                    </div>
                    <div id="refunded-summary-container" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); padding: 10px 15px; border-radius: 8px; display: flex; gap: 15px; font-size: 13px;">
                        <!-- Populated dynamically via AJAX -->
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table id="takeaway-refunded-list-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Token No</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Name</th>
                                <th style="text-align: left; padding: 12px 10px;">Customer Mobile</th>
                                <th style="text-align: left; padding: 12px 10px;">Total Refund Amount</th>
                                <th style="text-align: right; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="takeaway-refunded-list-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- All Transactions Section -->
            <div id="takeaway-transactions-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 15px; flex-wrap: wrap; gap: 15px;">
                    <div style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                        <div>
                            <label class="form-label" style="font-size: 11px; margin-bottom: 3px;">From Date</label>
                            <input type="date" id="counter-trans-start-date" class="discount-input" style="width: auto;" value="<?= $counterShiftStartDate ?>">
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 11px; margin-bottom: 3px;">From Time</label>
                            <input type="time" id="counter-trans-start-time" class="discount-input" style="width: 136px; min-width: 132px;" value="<?= htmlspecialchars($counterShiftCfg['start_time']) ?>">
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 11px; margin-bottom: 3px;">To Date</label>
                            <input type="date" id="counter-trans-end-date" class="discount-input" style="width: auto;" value="<?= $counterShiftEndDate ?>">
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 11px; margin-bottom: 3px;">To Time</label>
                            <input type="time" id="counter-trans-end-time" class="discount-input" style="width: 136px; min-width: 132px;" value="<?= htmlspecialchars($counterShiftCfg['end_time']) ?>">
                        </div>
                        <button onclick="loadCounterTransactionsReport()" class="btn-pay" style="padding: 9px 18px; border-radius: 8px; font-size: 13px; width: auto; margin: 0; background: var(--primary-grad); color: white; border: none; font-weight: 700; cursor: pointer;">🔍 Filter</button>
                        <button type="button" onclick="resetCounterTransToShift()" class="btn-secondary" style="padding: 9px 12px; border-radius: 8px; font-size: 12px;">🌙 Current Shift</button>
                    </div>
                    
                    <div id="counter-trans-summary" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); padding: 10px 18px; border-radius: 10px; display: flex; gap: 20px; font-size: 13px; align-items: center;">
                        <div><strong style="color:var(--text-muted);">Total Amount:</strong> <span id="counter-trans-total-amount" style="font-weight:700; color:var(--accent-green); font-size:16px;">0.000</span> <span style="color:var(--text-muted); font-size: 11px;"><?= htmlspecialchars($settings['currency_code']) ?></span></div>
                        <div style="border-left: 1px solid var(--card-border); padding-left: 15px;"><strong style="color:var(--text-muted);">Transactions:</strong> <span id="counter-trans-total-count" style="font-weight:700; font-size: 15px;">0</span></div>
                    </div>
                </div>

                <!-- Sub Category Tabs -->
                <div class="transactions-tabs" style="display: flex; gap: 10px; margin-bottom: 15px; border-bottom: 1px solid var(--card-border); overflow-x: auto; white-space: nowrap;">
                    <button class="counter-trans-tab-btn active" data-cat="all" onclick="filterCounterTransactionsTab('all')">All</button>
                    <button class="counter-trans-tab-btn" data-cat="self_order" onclick="filterCounterTransactionsTab('self_order')">Self Orders</button>
                    <button class="counter-trans-tab-btn" data-cat="waiter_order" onclick="filterCounterTransactionsTab('waiter_order')">Waiter Orders</button>
                    <button class="counter-trans-tab-btn" data-cat="takeaway" onclick="filterCounterTransactionsTab('takeaway')">Takeaway</button>
                    <button class="counter-trans-tab-btn" data-cat="online" onclick="filterCounterTransactionsTab('online')">Online Orders</button>
                    <button class="counter-trans-tab-btn" data-cat="cancelled" onclick="filterCounterTransactionsTab('cancelled')" style="color: #ef4444;">🚫 Cancelled Orders <span id="counter-cancelled-badge" style="background: rgba(239,68,68,0.15); color: #ef4444; padding: 2px 7px; border-radius: 10px; font-size: 11px; margin-left: 4px; font-weight: 700;">0</span></button>
                </div>

                <style>
                    .counter-trans-tab-btn {
                        background: none; border: none; padding: 8px 14px; font-weight: 600; font-size: 13px;
                        color: var(--text-muted); cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.2s;
                    }
                    .counter-trans-tab-btn:hover { color: var(--text-color); }
                    .counter-trans-tab-btn.active { color: #6366f1; border-bottom-color: #6366f1; font-weight: 700; }
                </style>

                <div style="overflow-x: auto;">
                    <table id="counter-transactions-table" class="display" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <th style="text-align: left; padding: 12px 10px;">Order ID</th>
                                <th style="text-align: left; padding: 12px 10px;">Date & Time</th>
                                <th style="text-align: left; padding: 12px 10px;">Type</th>
                                <th style="text-align: left; padding: 12px 10px;">Details</th>
                                <th style="text-align: left; padding: 12px 10px;">Status</th>
                                <th style="text-align: left; padding: 12px 10px;">Payment Method</th>
                                <th style="text-align: right; padding: 12px 10px;">Total Amount</th>
                                <th style="text-align: center; padding: 12px 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="counter-transactions-table-body">
                            <!-- Loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Petty Cash Book Section -->
            <div id="takeaway-petty-cash-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <?php include __DIR__ . '/partials/petty_cash_panel.php'; ?>
            </div>

            <!-- Total Collection Report Section -->
            <div id="takeaway-total-collection-section" class="panel-card" style="margin-bottom: 25px; display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
                    <div>
                        <h2 class="panel-title" style="margin-bottom: 4px;">💰 Total Collection Report</h2>
                        <div style="color: var(--text-muted); font-size: 13px;">Reconcile all collections by shift (Cash, Card, QR Pay, Online Platforms) with parent-child drill-down.</div>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" onclick="exportCounterTotalCollectionExcel()" class="btn-checkout" style="padding: 9px 18px; font-size: 13px; background: #059669; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                            <span>📥</span> Export to Excel (.xlsx)
                        </button>
                        <button type="button" onclick="exportCounterTotalCollectionCsv()" class="btn-secondary" style="padding: 9px 14px; font-size: 13px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <span>📄</span> CSV
                        </button>
                        <button type="button" onclick="printCounterTotalCollection()" class="btn-secondary" style="padding: 9px 14px; font-size: 13px; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <span>🖨️</span> Print Shift
                        </button>
                    </div>
                </div>

                <!-- Shift Presets Bar -->
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 18px; background: rgba(255,255,255,0.02); padding: 10px 14px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <span style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-right: 4px;">⚡ Quick Shifts:</span>
                    <button type="button" class="btn-shift-preset-counter active" id="btn-preset-counter-current" onclick="setCounterShiftPreset('current')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid #6366f1; background: rgba(99,102,241,0.16); color: #6366f1; cursor: pointer;">
                        🌙 Shift (<?= htmlspecialchars($counterShiftCfg['label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset-counter" id="btn-preset-counter-yesterday-shift" onclick="setCounterShiftPreset('yesterday_shift')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        🌙 Yesterday Shift (<?= htmlspecialchars($counterShiftCfg['label']) ?>)
                    </button>
                    <button type="button" class="btn-shift-preset-counter" id="btn-preset-counter-today" onclick="setCounterShiftPreset('today')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        ☀️ Today Full Day (00:00 - 23:59)
                    </button>
                    <button type="button" class="btn-shift-preset-counter" id="btn-preset-counter-yesterday" onclick="setCounterShiftPreset('yesterday')" style="padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 8px; border: 1px solid var(--card-border); background: transparent; color: var(--text-muted); cursor: pointer;">
                        📅 Yesterday Full Day
                    </button>
                </div>

                <!-- Custom Range Inputs Row -->
                <div style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 22px; background: rgba(255,255,255,0.01); padding: 14px; border-radius: 12px; border: 1px solid var(--card-border);">
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Date</label>
                        <input type="date" id="counter-tc-from-date" class="form-input" value="<?= $counterShiftStartDate ?>" style="padding: 8px 10px; font-size: 13px; width: 148px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">From Time</label>
                        <input type="time" id="counter-tc-from-time" class="form-input" value="<?= htmlspecialchars($counterShiftCfg['start_time']) ?>" style="padding: 8px 10px; font-size: 13px; width: 138px; min-width: 132px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Date</label>
                        <input type="date" id="counter-tc-to-date" class="form-input" value="<?= $counterShiftEndDate ?>" style="padding: 8px 10px; font-size: 13px; width: 148px; margin-bottom: 0;">
                    </div>
                    <div>
                        <label class="form-label" style="font-size: 11px; margin-bottom: 4px; display: block;">To Time</label>
                        <input type="time" id="counter-tc-to-time" class="form-input" value="<?= htmlspecialchars($counterShiftCfg['end_time']) ?>" style="padding: 8px 10px; font-size: 13px; width: 138px; min-width: 132px; margin-bottom: 0;">
                    </div>
                    <button type="button" onclick="loadCounterTotalCollectionReport()" class="btn-primary" style="padding: 9px 22px; font-size: 13px; margin-bottom: 0; font-weight: 700; box-shadow: 0 4px 12px rgba(99,102,241,0.28);">
                        🔍 Filter Shift
                    </button>
                    <div id="counter-tc-period-badge" style="margin-left: auto; font-size: 12px; color: var(--text-muted); align-self: center; font-weight: 600;">
                        <!-- Filled by JS -->
                    </div>
                </div>

                <!-- KPI Cards Row -->
                <div class="grid-3" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(185px, 1fr)); gap: 14px; margin-bottom: 24px;">
                    <!-- Cash KPI -->
                    <div class="panel-card" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>💵</span> Cash Drawer
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="counter-tc-cash-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="counter-tc-cash-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- Card KPI -->
                    <div class="panel-card" style="background: rgba(59, 130, 246, 0.05); border: 1px solid rgba(59, 130, 246, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>💳</span> Card Machine
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="counter-tc-card-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="counter-tc-card-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- QR Pay KPI -->
                    <div class="panel-card" style="background: rgba(168, 85, 247, 0.05); border: 1px solid rgba(168, 85, 247, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #a855f7; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>📱</span> BenefitPay / QR
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="counter-tc-qr-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="counter-tc-qr-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">0 transactions</div>
                    </div>

                    <!-- Online Platforms KPI -->
                    <div class="panel-card" style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); padding: 18px; border-radius: 14px; position: relative; overflow: hidden;">
                        <div style="font-size: 12px; font-weight: 700; color: #f59e0b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>🌐</span> Online Platforms
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="counter-tc-online-total" style="font-size: 26px; font-weight: 800; color: var(--text-color);">0.000</span>
                            <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="counter-tc-online-count" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500;">Talabat, Jahez, etc.</div>
                    </div>

                    <!-- GRAND TOTAL KPI -->
                    <div class="panel-card" style="background: linear-gradient(135deg, rgba(99,102,241,0.15), rgba(16,185,129,0.15)); border: 1.5px solid rgba(16, 185, 129, 0.4); padding: 18px; border-radius: 14px; position: relative; overflow: hidden; box-shadow: 0 4px 15px rgba(16,185,129,0.1);">
                        <div style="font-size: 12px; font-weight: 800; color: #10b981; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <span>👑</span> Grand Total Collection
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 6px;">
                            <span id="counter-tc-grand-total" style="font-size: 28px; font-weight: 900; color: #10b981;">0.000</span>
                            <span style="font-size: 13px; color: #10b981; font-weight: 700;"><?= htmlspecialchars($settings['currency_code'] ?? 'BHD') ?></span>
                        </div>
                        <div id="counter-tc-total-bills" style="font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 600;">0 Total Paid Orders</div>
                    </div>
                </div>

                <!-- Categorized Parent-Child Tables Container -->
                <div id="counter-tc-categories-container" style="display: flex; flex-direction: column; gap: 20px;">
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        Loading collection report data...
                    </div>
                </div>
            </div>

            <!-- Customer Directory Card -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 45px; margin-bottom: 14px;">
                <h1 class="screen-title" style="margin: 0;">
                    👥 Registered Customers (Loyalty Directory)
                </h1>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="button" onclick="exportCounterCustomersExcel()" class="btn-checkout" style="padding: 9px 16px; font-size: 13px; background: #059669; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(5,150,105,0.3);">
                        <span>📥</span> Export to Excel (.xlsx)
                    </button>
                    <button type="button" onclick="exportCounterCustomersVcard()" class="btn-checkout" style="padding: 9px 16px; font-size: 13px; background: #6366f1; border: none; color: white; font-weight: 700; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                        <span>📇</span> Export Business Cards (.vcf)
                    </button>
                </div>
            </div>

            <div class="panel-card" style="margin-bottom: 25px;">
                <div style="overflow-x: auto;">
                    <table id="cashier-customers-table">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Customer Name</th>
                                <th style="text-align: left;">Mobile Number</th>
                                <th style="text-align: left;">Gender</th>
                                <th style="text-align: right; width: 120px;">Total Visits</th>
                                <th style="text-align: right; width: 160px;">Total Amount Spent</th>
                                <th style="text-align: right; width: 160px;">Total Discount</th>
                                <th style="text-align: right; width: 160px;">Signup Date</th>
                            </tr>
                        </thead>
                        <tbody id="customers-table-body">
                            <!-- Populated dynamically via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Collect Payment Modal -->
    <div id="payment-modal" class="modal">
        <div class="modal-content" style="max-width: 620px; width: 95%; max-height: 92vh; overflow-y: auto;">
            <h3>Collect Payment</h3>
            <p style="color: var(--text-muted); font-size:14px; margin-top:5px;" id="modal-table-label">Table 0</p>
            
            <div style="font-size: 28px; font-weight: 800; margin-top: 15px; color: var(--text-color);" id="modal-amount-label">
                0.000 BHD
            </div>

            <div class="payment-methods-grid">
                <button class="pay-method-btn selected" id="modal-pay-btn-cash" onclick="selectPaymentMethod('cash', this)">
                    <span style="font-size:20px;">💵</span>
                    Cash
                </button>
                <button class="pay-method-btn" id="modal-pay-btn-card" onclick="selectPaymentMethod('card', this)">
                    <span style="font-size:20px;">💳</span>
                    Card
                </button>
                <button class="pay-method-btn" id="modal-pay-btn-qr" onclick="selectPaymentMethod('qr_pay', this)">
                    <span style="font-size:20px;">📱</span>
                    QR Pay
                </button>
                <button class="pay-method-btn" id="modal-pay-btn-online" onclick="selectPaymentMethod('online', this)">
                    <span style="font-size:20px;">🌐</span>
                    Online
                </button>
                <button class="pay-method-btn" id="modal-pay-btn-split" onclick="selectPaymentMethod('split', this)">
                    <span style="font-size:20px;">🔀</span>
                    Split
                </button>
            </div>

            <!-- Online Platform Selection Section -->
            <div id="modal-online-provider-section" style="display:none; margin-top: 15px; text-align: left; background: rgba(99, 102, 241, 0.05); padding: 12px 14px; border-radius: 14px; border: 1px solid rgba(99, 102, 241, 0.25);">
                <label style="font-size: 11px; font-weight: 700; color: #818cf8; display: block; margin-bottom: 5px; text-transform: uppercase;">🌐 Select Online Platform / Provider:</label>
                <select id="modal-online-platform-select" class="discount-input" style="width: 100%; padding: 8px 12px; font-weight: 600;">
                    <?php if (!empty($platforms)): ?>
                        <?php foreach ($platforms as $plat): ?>
                            <option value="<?= $plat['id'] ?>"><?= htmlspecialchars($plat['name']) ?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="1">Talabat</option>
                        <option value="2">Jahez</option>
                        <option value="3">Deliveroo</option>
                    <?php endif; ?>
                </select>
            </div>

            <!-- Split Payment Breakdown Section -->
            <div id="modal-split-section" style="display:none; margin-top: 15px; text-align: left; background: rgba(99, 102, 241, 0.05); padding: 14px; border-radius: 14px; border: 1px solid rgba(99, 102, 241, 0.25);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px;">
                    <span style="font-size: 12.5px; font-weight: 700; color: #818cf8; text-transform: uppercase;">🔀 Split Breakdown</span>
                    <button type="button" onclick="autoBalanceSplit()" style="background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.4); color: #818cf8; font-size: 11px; padding: 3px 8px; border-radius: 6px; cursor: pointer; font-weight: 600;">⚡ Auto Fill Remaining</button>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <label style="font-size: 12px; font-weight: 600; width: 85px; display: flex; align-items: center; gap: 4px;">💵 Cash:</label>
                        <div style="flex: 1;">
                            <input type="number" step="0.001" min="0" id="modal-split-cash" class="discount-input" style="width: 100%; text-align: right; font-weight: 700; font-size: 14px; padding: 6px 10px;" value="0.000" oninput="onSplitAmountChanged()">
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); width: 32px;"><?= htmlspecialchars($settings['currency_code']) ?></span>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <label style="font-size: 12px; font-weight: 600; width: 85px; display: flex; align-items: center; gap: 4px;">💳 Card:</label>
                        <div style="flex: 1;">
                            <input type="number" step="0.001" min="0" id="modal-split-card" class="discount-input" style="width: 100%; text-align: right; font-weight: 700; font-size: 14px; padding: 6px 10px;" value="0.000" oninput="onSplitAmountChanged()">
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); width: 32px;"><?= htmlspecialchars($settings['currency_code']) ?></span>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <label style="font-size: 12px; font-weight: 600; width: 85px; display: flex; align-items: center; gap: 4px;">📱 QR Pay:</label>
                        <div style="flex: 1;">
                            <input type="number" step="0.001" min="0" id="modal-split-qr" class="discount-input" style="width: 100%; text-align: right; font-weight: 700; font-size: 14px; padding: 6px 10px;" value="0.000" oninput="onSplitAmountChanged()">
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); width: 32px;"><?= htmlspecialchars($settings['currency_code']) ?></span>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <label style="font-size: 12px; font-weight: 600; width: 85px; display: flex; align-items: center; gap: 4px;">🌐 Online:</label>
                        <div style="flex: 1;">
                            <input type="number" step="0.001" min="0" id="modal-split-online" class="discount-input" style="width: 100%; text-align: right; font-weight: 700; font-size: 14px; padding: 6px 10px;" value="0.000" oninput="onSplitAmountChanged()">
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); width: 32px;"><?= htmlspecialchars($settings['currency_code']) ?></span>
                    </div>
                </div>

                <!-- Live Balance Status -->
                <div style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed var(--card-border); display: flex; justify-content: space-between; align-items: center; font-size: 12px;">
                    <div>
                        <span style="color: var(--text-muted);">Entered:</span>
                        <strong id="modal-split-entered-label" style="margin-left: 4px; font-size: 13px;">0.000</strong>
                    </div>
                    <div>
                        <span style="color: var(--text-muted);">Remaining:</span>
                        <strong id="modal-split-remaining-label" style="margin-left: 4px; font-size: 13px; color: #ef4444;">0.000</strong>
                    </div>
                </div>
            </div>

            <!-- Customer Loyalty Details -->
            <div style="margin-top: 15px; text-align: left; background: rgba(255,255,255,0.02); padding: 15px; border-radius: 16px; border: 1px solid var(--card-border);">
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; margin-bottom: 10px; border-bottom: 1px solid var(--card-border); padding-bottom: 6px;">Loyalty / Customer Info</div>
                
                <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                    <div style="flex: 1;">
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display:block; margin-bottom:4px;">Mobile Number</label>
                        <input type="tel" id="modal-cust-mobile" class="discount-input" placeholder="e.g. 33445566" oninput="lookupCustomerLoyalty()">
                    </div>
                    <div style="flex: 1;">
                        <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display:block; margin-bottom:4px;">Customer Name</label>
                        <input type="text" id="modal-cust-name" class="discount-input" placeholder="Customer Name">
                    </div>
                </div>

                <div style="margin-bottom: 10px;">
                    <label style="font-size: 11px; color: var(--text-muted); font-weight: 600; display:block; margin-bottom:4px;">Gender</label>
                    <select id="modal-cust-gender" class="discount-input" style="width:100%;">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <!-- Live Loyalty Info display -->
                <div id="modal-loyalty-info" style="display:none; font-size:12px; padding:10px; border-radius:10px; background:rgba(99, 102, 241, 0.08); border:1px solid rgba(99, 102, 241, 0.2); cursor:pointer;" onclick="showVisitHistory()">
                    <!-- Updated dynamically -->
                </div>
            </div>

            <!-- Discount Section -->
            <div style="margin-top: 20px; text-align: left; background: rgba(255,255,255,0.02); padding: 15px; border-radius: 16px; border: 1px solid var(--card-border);">
                <label style="font-size: 13px; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 8px;">Discount Percentage (%)</label>
                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 12px;">
                    <input type="number" id="modal-discount-input" min="0" max="100" value="0" oninput="calculateDiscountedTotal()" class="discount-input" placeholder="e.g. 10">
                    <span style="font-weight: 800; font-size: 16px; color: var(--text-muted);">%</span>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-top: 8px; color: var(--text-muted);">
                    <span>Discount Amount:</span>
                    <span id="modal-discount-amount-label" class="price-text">0.000 BHD</span>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 22px; font-weight: 800; border-top: 1px dashed var(--card-border); margin-top: 10px; padding-top: 10px;">
                    <span>Net Payable:</span>
                    <span id="modal-net-payable-label" style="color: var(--accent-green);" class="price-text">0.000 BHD</span>
                </div>
            </div>

            <button onclick="confirmPayment()" class="btn-pay-confirm" style="margin-top: 20px;">Complete Checkout</button>
            <br>
            <button onclick="closePaymentModal()" class="modal-close">Cancel</button>
        </div>
    </div>

    <!-- View Bill Items Modal -->
    <div id="bill-items-modal" class="modal">
        <div class="modal-content" style="max-width: 700px; text-align: left;">
            <h3 style="text-align: center; margin-bottom: 5px;">Bill Details</h3>
            <p style="color: var(--text-muted); font-size:14px; text-align: center; margin-bottom: 20px;" id="view-modal-table-label">Table 0</p>
            
            <div style="max-height: 250px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1px solid var(--card-border);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--card-border);">
                            <th style="padding: 8px 5px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); text-align: left;">Item</th>
                            <th style="padding: 8px 5px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); text-align: center; width: 60px;">Qty</th>
                            <th style="padding: 8px 5px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); text-align: right; width: 90px;">Price</th>
                            <th style="padding: 8px 5px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); text-align: right; width: 100px;">Total</th>
                            <th style="padding: 8px 5px; width: 30px;"></th>
                        </tr>
                    </thead>
                    <tbody id="view-modal-items-body">
                        <!-- Loaded dynamically -->
                    </tbody>
                </table>
            </div>

            <div style="padding-top: 5px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: var(--text-muted); font-weight: 500;">Subtotal:</span>
                    <span id="view-modal-subtotal" class="price-text">0.000 BHD</span>
                </div>
                <div id="view-modal-service-row" style="display: none; justify-content: space-between; margin-bottom: 8px; color: #a855f7;">
                    <span style="font-weight: 500;">Service Fee:</span>
                    <span id="view-modal-service" class="price-text">+0.000 BHD</span>
                </div>
                <div id="view-modal-delivery-row" style="display: none; justify-content: space-between; margin-bottom: 8px; color: #38bdf8;">
                    <span style="font-weight: 500;">Delivery Fee:</span>
                    <span id="view-modal-delivery" class="price-text">+0.000 BHD</span>
                </div>
                <div id="view-modal-discount-row" style="display: none; justify-content: space-between; margin-bottom: 8px; color: #ef4444;">
                    <span style="font-weight: 500;">Discount:</span>
                    <span id="view-modal-discount" class="price-text">-0.000 BHD</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="color: var(--text-muted); font-weight: 500;" id="view-modal-tax-type">Tax:</span>
                    <span id="view-modal-tax" class="price-text" style="color: var(--accent-orange);">0.000 BHD</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-top: 12px; padding-top: 10px; border-top: 1px dashed var(--card-border); font-size: 18px; font-weight: 800;">
                    <span>Grand Total:</span>
                    <span id="view-modal-grand-total" style="color: var(--accent-green);" class="price-text">0.000 BHD</span>
                </div>
            </div>

            <!-- Add Counter Items Section -->
            <div id="counter-items-section" style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed var(--card-border); display: none;">
                <h4 id="counter-item-add-label" style="font-size: 13px; font-weight: 700; margin-bottom: 10px; color: var(--text-color); display: flex; align-items: center; gap: 6px;">🛒 Add Counter Items (Cookies, Chocolates, Cold Drinks, etc.)</h4>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <select id="counter-item-select" style="flex: 1; padding: 10px; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); font-size: 13px;">
                        <option value="">Choose an item...</option>
                    </select>
                    <input type="number" id="counter-item-qty" value="1" min="1" style="width: 70px; padding: 10px; text-align: center; border-radius: 8px; background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-color); font-size: 13px;">
                    <button onclick="addCounterItem()" class="btn-pay" style="padding: 10px 20px; border-radius: 8px; font-size: 13px; margin: 0; width: auto; background: var(--primary-grad); border: none; color: white;">Add to Bill</button>
                </div>
            </div>

            <div id="view-modal-actions-container" style="text-align: center; margin-top: 25px; display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                <button onclick="closeBillItemsModal()" class="btn-pay-confirm" style="width: auto; padding: 10px 40px; display: inline-block;">Close</button>
            </div>
        </div>
    </div>
    <div id="order-refund-modal" class="modal" onclick="if(event.target===this) closeRefundModal()">
        <div class="modal-content" style="max-width: 600px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border); padding-bottom: 10px; margin-bottom: 15px;">
                <h3 style="margin: 0;">Refund Details - Token <span id="refund-token-display"></span></h3>
                <button onclick="closeRefundModal()" style="background: transparent; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted);">&times;</button>
            </div>
            <div id="refund-items-container" style="max-height: 400px; overflow-y: auto; margin-bottom: 20px;">
                <!-- Populated dynamically -->
            </div>
            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--card-border); padding-top:15px;">
                <div style="color:var(--text-muted); font-size:14px;">Review items and process refund.</div>
                <button class="btn-pay" id="process-order-refund-btn" style="background:#ef4444; border:none; color:white; padding:12px 24px; border-radius:8px; font-weight:700; cursor:pointer; font-size:16px;">
                    Refund Entire Order (<span id="refund-total-display"></span>)
                </button>
            </div>
        </div>
    </div>

    <!-- Admin Approval List Modal -->
    <div id="engaged-tables-modal" class="modal">
        <div class="modal-content" style="max-width: 500px; text-align: left;">
            <h3 style="text-align: center; margin-bottom: 5px;">🍽️ Table Status</h3>
            <p style="color: var(--text-muted); font-size:13px; text-align: center; margin-bottom: 20px;">Click on any active table to inspect its current orders and details.</p>
            
            <div id="modal-engaged-tables-list" style="display: flex; flex-direction: column; gap: 12px; max-height: 380px; overflow-y: auto; padding: 4px;">
                <!-- Occupied tables listed dynamically -->
                <div style="text-align: center; padding: 20px; color: var(--text-muted); font-size: 13px;">No engaged tables.</div>
            </div>

            <div style="text-align: center; margin-top: 25px;">
                <button onclick="closeEngagedTablesModal()" class="btn-pay-confirm" style="width: auto; padding: 10px 40px; display: inline-block;">Close</button>
            </div>
        </div>
    </div>

    <script>
        const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
        const rootPath = basePath.replace(/\/counter$/, '');
        let pendingBills = [];
        let engagedTables = [];
        let selectedBillId = null;
        let selectedPaymentMethod = 'cash';
        let customerLoyaltyData = null;
        let currentOpenOrderId = null;
        let counterProducts = [];
        var takeawayReadyTable = null;
        var lastTakeawayDeliveryQueueJson = '';
        window.lastTakeawayDeliveryQueueJson = '';
        var takeawayRefundsTable = null;
        var lastPendingRefundsJson = '';
        window.lastPendingRefundsJson = '';
        const currencyCode = '<?= htmlspecialchars($settings['currency_code']) ?>';
        const isSuperAdmin = <?= (($_SESSION['username'] ?? '') === 'superadmin') ? 'true' : 'false' ?>;
        const canCancel = <?= (in_array(($_SESSION['username'] ?? ''), ['superadmin', 'admin', 'counter']) || in_array(($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''), ['admin', 'counter', 'cashier'])) ? 'true' : 'false' ?>;

        function toggleQrDropdown(e) {
            if (e) e.stopPropagation();
            const dropdown = document.getElementById('qr-tools-dropdown');
            if (dropdown) dropdown.classList.toggle('open');
        }

        function closeQrDropdown() {
            const dropdown = document.getElementById('qr-tools-dropdown');
            if (dropdown) dropdown.classList.remove('open');
        }

        window.addEventListener('click', function(e) {
            if (!e.target.closest('#qr-tools-dropdown')) {
                closeQrDropdown();
            }
        });

        function fetchBills() {
            fetch(basePath + '/bills')
                .then(res => res.json())
                .then(data => {
                    pendingBills = data.bills;
                    renderBills(data.bills);
                })
                .catch(err => console.error('Error fetching bills:', err));
        }

        function fetchEngagedTables() {
            fetch(basePath + '/engaged-tables')
                .then(res => res.json())
                .then(data => {
                    engagedTables = data.tables;
                    if (document.getElementById('engaged-tables-modal').style.display === 'flex') {
                        refreshEngagedTablesModalContent();
                    }
                })
                .catch(err => console.error('Error fetching engaged tables:', err));
        }

        function renderBills(bills) {
            const container = document.getElementById('bills-table-container');
            if (!bills || bills.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-bottom:15px; opacity:0.5;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3>No Bills Awaiting Payment</h3>
                        <p style="margin-top:5px; font-size:14px;">Tables closed by waiters will display here immediately.</p>
                    </div>
                `;
                return;
            }

            // Group bills by table_number, or by token if it's a takeaway or online
            const groups = {};
            bills.forEach(bill => {
                let tbl = bill.table_number;
                if (bill.order_type === 'take_away' || bill.order_type === 'online') {
                    tbl = 'TW-' + (bill.token_number || bill.id);
                } else if (tbl === null || tbl === 'null') {
                    tbl = '0';
                }
                
                if (!groups[tbl]) {
                    groups[tbl] = [];
                }
                groups[tbl].push(bill);
            });

            // Sort table numbers: Put Take Away and Online orders at the TOP so Cashier sees them immediately
            const sortedTables = Object.keys(groups).sort((a, b) => {
                if (a.startsWith('TW-') && b.startsWith('TW-')) {
                    return b.localeCompare(a); // Most recent token first
                } else if (a.startsWith('TW-')) {
                    return -1; // Take Away at the TOP
                } else if (b.startsWith('TW-')) {
                    return 1;
                }
                return parseInt(a) - parseInt(b);
            });

            let html = '';

            sortedTables.forEach(tableNum => {
                const tableBills = groups[tableNum];
                const isGrouped = tableBills.length > 1;
                const sampleBill = tableBills[0];
                
                let groupLabel = '';
                if (String(tableNum).startsWith('TW-')) {
                    if (sampleBill.order_type === 'online') {
                        groupLabel = '🌐 ' + (sampleBill.platform_name || 'Online') + ' • Order ' + (sampleBill.platform_order_number || sampleBill.token_number);
                    } else {
                        groupLabel = 'Take Away (TW) • Token ' + String(tableNum).replace('TW-', '');
                    }
                } else if (tableNum === '0' || tableNum === 0 || tableNum === 'null' || tableNum === null) {
                    groupLabel = 'Take Away Orders';
                } else {
                    groupLabel = 'Table T' + tableNum;
                }

                html += `
                    <div class="table-group-card" style="margin-bottom: 25px; border: 1px solid var(--card-border); border-radius: 16px; overflow: hidden; background: rgba(255,255,255,0.01);">
                        <div class="table-group-header" style="background: rgba(255,255,255,0.03); padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border);">
                            <div style="display:flex; align-items:center; gap: 10px;">
                                <span class="table-badge" style="font-size:14px; padding:6px 12px; ${sampleBill.order_type === 'online' ? 'background:var(--accent-green);' : ''}">
                                    ${groupLabel}
                                </span>
                                <span style="font-size:13px; color:var(--text-muted); font-weight:600;">(${tableBills.length} pending bill${tableBills.length > 1 ? 's' : ''})</span>
                            </div>
                            ${isGrouped && !String(tableNum).startsWith('TW-') ? `
                                <button onclick="mergeBills(${tableNum})" class="btn-action" style="background: var(--primary-grad); border: none; color: white; padding: 6px 14px; font-size: 12px; font-weight: 700; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                    Merge All Bills
                                </button>
                            ` : ''}
                        </div>
                        <div style="padding: 10px 15px; overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom:1px solid var(--card-border);">
                                        <th style="text-align: left; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Bill ID / Info</th>
                                        <th style="text-align: left; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Closed Time</th>
                                        <th style="text-align: left; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Waiter</th>
                                        <th style="text-align: right; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Subtotal</th>
                                        <th style="text-align: right; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Tax</th>
                                        <th style="text-align: right; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted);">Grand Total</th>
                                        <th style="text-align: center; padding: 10px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); width: 380px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                `;

                tableBills.forEach(bill => {
                    const sub = parseFloat(bill.subtotal).toFixed(window.PRICE_DECIMALS || 3);
                    const tax = parseFloat(bill.tax_amount).toFixed(window.PRICE_DECIMALS || 3);
                    const grand = parseFloat(bill.grand_total).toFixed(window.PRICE_DECIMALS || 3);
                    const date = new Date(bill.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    
                    let infoCol = `#${bill.id}`;
                    if (bill.order_type === 'take_away' || bill.order_type === 'online') {
                        let customerInfo = bill.customer_name || '';
                        if (bill.customer_mobile) {
                            customerInfo += customerInfo ? ` - ${bill.customer_mobile}` : bill.customer_mobile;
                        }
                        
                        if (bill.order_type === 'online') {
                            infoCol += `<br><span style="font-size:14px; font-weight:800; color:var(--accent-green);">🌐 ${bill.platform_name || 'Online'}<br>Order: ${bill.platform_order_number || bill.token_number}</span><br><span style="font-size:11px;">${customerInfo}</span>`;
                        } else {
                            infoCol += `<br><span style="font-size:14px; font-weight:800; color:var(--accent-orange);">Token: ${bill.token_number}</span><br><span style="font-size:11px;">${customerInfo}</span>`;
                        }
                    }

                    html += `
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.02);">
                            <td style="padding: 12px 10px; font-weight: 700; color: var(--text-muted); line-height:1.3;">${infoCol}</td>
                            <td style="padding: 12px 10px;">${date}</td>
                            <td style="padding: 12px 10px; font-weight:600;">${bill.waiter_name || 'Self-Order'}</td>
                            <td style="padding: 12px 10px; text-align: right;" class="price-text">${sub} ${currencyCode}</td>
                            <td style="padding: 12px 10px; text-align: right;" class="price-text">${tax} ${currencyCode}</td>
                            <td style="padding: 12px 10px; text-align: right; font-weight:700; color:var(--accent-green);" class="price-text">${grand} ${currencyCode}</td>
                            <td style="padding: 12px 10px; text-align: center;">
                                <button onclick="openOrderItemsModal(${bill.order_id})" class="btn-action btn-view-items" style="margin-right: 4px; padding: 5px 10px; font-size: 11px;">
                                    Items
                                </button>
                                <button onclick="printBill(${bill.id})" class="btn-action btn-print" style="margin-right: 4px; padding: 5px 10px; font-size: 11px;">
                                    Print
                                </button>
                                ${getDeliveryActionHtml(bill, bill.order_id, bill.id, bill.customer_name, bill.customer_mobile, grand)}
                                <button onclick="deleteBill(${bill.id})" class="btn-action" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--accent-red); margin-right: 4px; padding: 5px 10px; font-size: 11px; border-radius: 8px; cursor: pointer; transition: all 0.2s;">
                                    Delete
                                </button>
                                <button onclick="openPaymentModal(${bill.id})" class="btn-action btn-pay" style="padding: 5px 12px; font-size:11px;">Pay</button>
                            </td>
                        </tr>
                    `;
                });

                html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function openOrderItemsModal(orderId) {
            currentOpenOrderId = orderId;
            $('#counter-item-select').val('').trigger('change');
            fetch(basePath + '/order/' + orderId)
                .then(res => res.json())
                .then(data => {
                    const order = data.order;
                    if (!order) return;

                    // Show or hide counter items addition panel
                    if (order.status === 'active' || order.status === 'closed') {
                        document.getElementById('counter-items-section').style.display = 'block';
                    } else {
                        document.getElementById('counter-items-section').style.display = 'none';
                    }

                    if (order.order_type === 'take_away') {
                        document.getElementById('view-modal-table-label').innerText = 'Take Away • Token: ' + order.token_number + ' • ' + (order.customer_name || 'Walk-in');
                    } else if (order.order_type === 'online') {
                        // We might not have platform_name in this specific API endpoint if it only fetches order by ID without join. 
                        // Let's just use token or platform_order_number if available.
                        document.getElementById('view-modal-table-label').innerText = '🌐 Online Order • ' + (order.platform_order_number || order.token_number) + ' • ' + (order.customer_name || 'Walk-in');
                    } else {
                        document.getElementById('view-modal-table-label').innerText = 'Table T' + order.table_number + ' • ' + (order.waiter_name || 'Self-Order');
                    }
                    
                    let itemsHtml = '';
                    if (order.items && order.items.length > 0) {
                        order.items.forEach(item => {
                            const price = parseFloat(item.price).toFixed(window.PRICE_DECIMALS || 3);
                            const total = parseFloat(item.subtotal_price).toFixed(window.PRICE_DECIMALS || 3);
                            const canDelete = (order.status === 'active' || order.status === 'closed');
                            itemsHtml += `
                                <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                    <td style="padding: 10px 5px; font-weight: 500; font-size: 14px; text-align: left;">${item.name}</td>
                                    <td style="padding: 10px 5px; text-align: center; font-weight: 600; font-size: 14px;">${item.total_quantity}</td>
                                    <td style="padding: 10px 5px; text-align: right; font-size: 14px;" class="price-text">${price} ${currencyCode}</td>
                                    <td style="padding: 10px 5px; text-align: right; font-weight: 600; color: var(--text-color); font-size: 14px;" class="price-text">${total} ${currencyCode}</td>
                                    <td style="padding: 10px 5px; text-align: center;">
                                        ${canDelete ? `
                                            <button type="button" 
                                                    onclick="deleteCounterItem(this)" 
                                                    data-product-id="${item.product_id}" 
                                                    data-item-name="${encodeURIComponent(item.name || '')}" 
                                                    style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); color: #ef4444; cursor: pointer; font-size: 14px; width: 32px; height: 32px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s;" 
                                                    onmouseover="this.style.background='#ef4444'; this.style.color='#fff';" 
                                                    onmouseout="this.style.background='rgba(239, 68, 68, 0.12)'; this.style.color='#ef4444';"
                                                    title="Remove Item">
                                                🗑️
                                            </button>
                                        ` : ''}
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        itemsHtml = `
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 15px; color: var(--text-muted); font-size: 13px;">No items ordered yet.</td>
                            </tr>
                        `;
                    }
                    
                    document.getElementById('view-modal-items-body').innerHTML = itemsHtml;
                    document.getElementById('view-modal-subtotal').innerText = parseFloat(order.subtotal || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
                    
                    const delFee = parseFloat(order.delivery_fee || 0);
                    const servFee = parseFloat(order.service_fee || 0);
                    const disc = parseFloat(order.discount_amount || 0);
                    const isOnline = (order.order_type === 'online');
                    const grand = parseFloat(order.grand_total || 0);

                    const servRow = document.getElementById('view-modal-service-row');
                    if (servRow) {
                        if (servFee > 0) {
                            servRow.style.display = 'flex';
                            document.getElementById('view-modal-service').innerText = '+' + servFee.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
                        } else {
                            servRow.style.display = 'none';
                        }
                    }

                    const delRow = document.getElementById('view-modal-delivery-row');
                    if (delRow) {
                        if (delFee > 0) {
                            delRow.style.display = 'flex';
                            document.getElementById('view-modal-delivery').innerText = '+' + delFee.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
                        } else {
                            delRow.style.display = 'none';
                        }
                    }

                    const discRow = document.getElementById('view-modal-discount-row');
                    if (discRow) {
                        if (disc > 0) {
                            discRow.style.display = 'flex';
                            document.getElementById('view-modal-discount').innerText = '-' + disc.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
                        } else {
                            discRow.style.display = 'none';
                        }
                    }

                    const taxLabel = isOnline ? 'VAT (Incl.):' : (order.tax_amount > 0 ? 'Tax Amount:' : 'Tax:');
                    document.getElementById('view-modal-tax-type').innerText = taxLabel;
                    document.getElementById('view-modal-tax').innerText = parseFloat(order.tax_amount || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
                    
                    document.getElementById('view-modal-grand-total').innerText = grand.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;

                    // Action buttons in details modal
                    // Action buttons in details modal
                    let actionsHtml = `<button onclick="closeBillItemsModal()" class="btn-pay-confirm" style="width: auto; padding: 10px 30px; display: inline-block;">Close</button>`;
                    
                    if (order.order_type === 'online') {
                        if (order.status === 'active') {
                            if (!order.items || order.items.length === 0) {
                                actionsHtml = `
                                    <button onclick="cancelOnlineOrder(${order.id})" class="btn-pay-confirm" style="width: auto; padding: 10px 20px; display: inline-block; background: var(--accent-red); border: 1px solid var(--accent-red);">❌ Cancel Order</button>
                                    ${actionsHtml}
                                `;
                            } else {
                                actionsHtml = `
                                    <button onclick="confirmOnlineOrderToKOT(${order.id})" class="btn-pay-confirm" style="width: auto; padding: 10px 20px; display: inline-block; background: var(--accent-green); border: 1px solid var(--accent-green);">✅ Confirm & Send to KOT</button>
                                    ${actionsHtml}
                                `;
                            }
                        }
                    } else {
                        if (!order.items || order.items.length === 0) {
                            actionsHtml = `
                                <button onclick="releaseTable(${order.id})" class="btn-pay-confirm" style="width: auto; padding: 10px 20px; display: inline-block; background: var(--accent-red); border: 1px solid var(--accent-red);">🔓 Release Table & Make Available</button>
                                ${actionsHtml}
                            `;
                        } else if (order.status === 'active') {
                            actionsHtml = `
                                <button onclick="closeTableAndGenerateBill(${order.id})" class="btn-pay-confirm" style="width: auto; padding: 10px 20px; display: inline-block; background: var(--accent-orange); border: 1px solid var(--accent-orange);">🔒 Close Table & Generate Bill</button>
                                ${actionsHtml}
                            `;
                        } else if (order.status === 'closed' && order.bill_id) {
                            actionsHtml = `
                                <button onclick="closeBillItemsModal(); openPaymentModal(${order.bill_id})" class="btn-pay-confirm" style="width: auto; padding: 10px 20px; display: inline-block; background: var(--accent-green); border: 1px solid var(--accent-green);">💳 Proceed to Payment</button>
                                ${actionsHtml}
                            `;
                        }
                    }
                    
                    document.getElementById('view-modal-actions-container').innerHTML = actionsHtml;
                    
                    populateItemsDropdown(order.order_type);
                    document.getElementById('bill-items-modal').style.display = 'flex';
                })
                .catch(err => console.error('Error loading order details:', err));
        }

        function closeBillItemsModal() {
            document.getElementById('bill-items-modal').style.display = 'none';
            $('#counter-item-select').val('').trigger('change');
        }

        let allProducts = [];
        function fetchCounterItems() {
            // Fetch Counter items
            fetch(basePath + '/products/counter-items')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        counterProducts = data.items;
                    }
                })
                .catch(err => console.error('Error fetching counter products:', err));
                
            // Fetch All items for Online Orders
            fetch(basePath + '/products/all-available')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        allProducts = data.items;
                    }
                })
                .catch(err => console.error('Error fetching all products:', err));
        }

        function populateItemsDropdown(orderType) {
            const select = document.getElementById('counter-item-select');
            if (select) {
                const itemsToUse = (orderType === 'online') ? allProducts : counterProducts;
                const labelText = (orderType === 'online') ? 'Add Item to Online Order' : 'Add Counter Item (Water, Extra, etc.)';
                document.getElementById('counter-item-add-label').innerText = labelText;
                
                select.innerHTML = '<option value="">Choose an item...</option>';
                itemsToUse.forEach(item => {
                    select.innerHTML += `<option value="${item.id}">${item.name} (${parseFloat(item.price).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode})</option>`;
                });
                // Initialize Select2 search dropdown
                $('#counter-item-select').select2({
                    dropdownParent: $('#bill-items-modal')
                });
            }
        }

        function addCounterItem() {
            if (!currentOpenOrderId) return;
            
            const productId = document.getElementById('counter-item-select').value;
            const quantity = parseInt(document.getElementById('counter-item-qty').value) || 1;
            
            if (!productId) {
                Swal.fire({
                    title: 'Error',
                    text: 'Please select a counter item first.',
                    icon: 'error',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            fetch(basePath + '/order/add-counter-items/' + currentOpenOrderId, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Item added to bill successfully.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    
                    document.getElementById('counter-item-qty').value = 1;
                    $('#counter-item-select').val('').trigger('change');
                    
                    openOrderItemsModal(currentOpenOrderId);
                    fetchBills();
                    fetchEngagedTables();
                    fetchSummary();
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.error || 'Failed to add item.',
                        icon: 'error',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                }
            })
            .catch(err => console.error('Error adding counter item:', err));
        }

        function deleteCounterItem(target, explicitName = null) {
            if (!currentOpenOrderId) return;
            
            let productId = null;
            let itemName = 'this item';
            
            if (target && typeof target === 'object' && target.dataset) {
                productId = parseInt(target.dataset.productId);
                if (target.dataset.itemName) {
                    try {
                        itemName = decodeURIComponent(target.dataset.itemName);
                    } catch (e) {
                        itemName = target.dataset.itemName;
                    }
                }
            } else if (typeof target === 'number' || typeof target === 'string') {
                productId = parseInt(target);
                if (explicitName) itemName = explicitName;
            }
            
            if (!productId) {
                console.error('Invalid productId for deletion:', target);
                return;
            }
            
            Swal.fire({
                title: 'Remove Item?',
                text: `Are you sure you want to remove "${itemName}" from this bill?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, remove it',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/order/remove-item/' + currentOpenOrderId, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ product_id: productId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Removed!',
                                text: 'Item removed successfully.',
                                icon: 'success',
                                timer: 1200,
                                showConfirmButton: false,
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                            openOrderItemsModal(currentOpenOrderId);
                            fetchBills();
                            fetchEngagedTables();
                            fetchSummary();
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.error || 'Failed to remove item.',
                                icon: 'error',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                        }
                    })
                    .catch(err => console.error('Error removing counter item:', err));
                }
            });
        }

        function getAndroidBridge() {
            try {
                if (typeof window.AndroidPrintBridge !== 'undefined' && window.AndroidPrintBridge) {
                    return window.AndroidPrintBridge;
                }
            } catch (e) {}
            try {
                if (window.parent && window.parent !== window && typeof window.parent.AndroidPrintBridge !== 'undefined' && window.parent.AndroidPrintBridge) {
                    return window.parent.AndroidPrintBridge;
                }
            } catch (e) {}
            return null;
        }

        function getEffectivePrinterConfig() {
            let ip = '';
            let port = 0;

            // 1. Check URL parameters (e.g. from SaNDS Driver iframe loading)
            try {
                const urlParams = new URLSearchParams(window.location.search);
                const qIp = urlParams.get('station_printer_ip') || urlParams.get('printer_ip');
                const qPort = urlParams.get('station_printer_port') || urlParams.get('printer_port');
                if (qIp) {
                    ip = qIp.trim();
                    port = parseInt(qPort) || 0;
                    try {
                        localStorage.setItem('sands_printer_ip', ip);
                        if (port) localStorage.setItem('sands_printer_port', port);
                    } catch (e) {}
                }
            } catch (e) {}

            // 2. Check localStorage (persisted on this origin from previous navigation/sync)
            if (!ip) {
                try {
                    const savedIp = localStorage.getItem('sands_printer_ip');
                    if (savedIp) {
                        ip = savedIp.trim();
                        port = parseInt(localStorage.getItem('sands_printer_port') || '0') || 0;
                    }
                } catch (e) {}
            }

            // 3. Check sands_kot_config if present
            if (!ip) {
                try {
                    const localCfg = JSON.parse(localStorage.getItem('sands_kot_config') || '{}');
                    if (localCfg && localCfg.printerIp) {
                        ip = String(localCfg.printerIp).trim();
                        port = parseInt(localCfg.printerPort) || 0;
                    }
                } catch (e) {}
            }

            // 4. Safe check of window.parent.currentConfig (same-origin only)
            if (!ip) {
                try {
                    if (window.parent && window.parent !== window && window.parent.currentConfig && window.parent.currentConfig.printerIp) {
                        ip = String(window.parent.currentConfig.printerIp).trim();
                        port = parseInt(window.parent.currentConfig.printerPort) || 0;
                    }
                } catch (e) {}
            }

            // 5. Fallback to server default
            if (!ip) {
                ip = '<?= $settings['billing_printer_ip'] ?? $settings['printer_ip'] ?? '192.168.8.101' ?>';
            }
            if (!port) {
                port = parseInt('<?= $settings['billing_printer_port'] ?? $settings['printer_port'] ?? 9100 ?>') || 9100;
            }
            return { ip, port };
        }

        // Listen for live printer config updates from parent driver window
        window.addEventListener('message', function(e) {
            if (e.data && e.data.action === 'sands_printer_config_update') {
                if (e.data.printerIp) {
                    try {
                        localStorage.setItem('sands_printer_ip', String(e.data.printerIp).trim());
                        if (e.data.printerPort) localStorage.setItem('sands_printer_port', parseInt(e.data.printerPort) || 9100);
                        if (e.data.printerSize) localStorage.setItem('sands_printer_size', parseInt(e.data.printerSize) || 80);
                    } catch (err) {}
                }
            }
        });

        function printBill(billId) {
            const printerMode = '<?= $settings['printer_mode'] ?? 'network' ?>';
            const effective = getEffectivePrinterConfig();
            const printerIp = effective.ip;
            const printerPort = effective.port;
            const bridge = getAndroidBridge();

            if (printerMode === 'browser') {
                const url = rootPath + '/counter/print/' + billId;
                window.open(url, '_blank', 'width=450,height=600,menubar=no,toolbar=no,location=no');
                return;
            }

            // Network / Silent Direct ESC/POS printing with Device-Specific IP
            fetch(rootPath + '/counter/direct-print/' + billId + '?printer_ip=' + encodeURIComponent(printerIp) + '&printer_port=' + printerPort)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: '🖨️ Bill Printed to EASY+ POS',
                                text: 'Dispatched to ' + printerIp,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    } else if (bridge && data.base64 && typeof bridge.printTcp === 'function') {
                        try {
                            const resStr = bridge.printTcp(printerIp, printerPort, data.base64);
                            let parsed = { success: false, error: 'Unknown response' };
                            try { parsed = JSON.parse(resStr); } catch (e) {}
                            if (parsed.success) {
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        title: '🖨️ Bill Printed to EASY+ POS',
                                        text: 'Dispatched to ' + printerIp,
                                        showConfirmButton: false,
                                        timer: 2000
                                    });
                                }
                            } else {
                                throw new Error(parsed.error || 'Failed to communicate with printer');
                            }
                        } catch (err) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'error',
                                    title: 'Printer error: ' + err.message,
                                    showConfirmButton: false,
                                    timer: 3500
                                });
                            }
                        }
                    } else if (window.parent && window.parent !== window && data.base64) {
                        // Relay via postMessage if running in SaNDS Driver iframe
                        window.parent.postMessage({ action: 'sands_print_escpos', base64: data.base64, printer_ip: printerIp, printer_port: printerPort }, '*');
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: '🖨️ Bill Sent to Printer Driver',
                                text: 'Dispatched to ' + printerIp,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'warning',
                                title: 'Printer offline (' + (data.error || 'Check printer IP: ' + printerIp) + ')',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    }
                })
                .catch(err => {
                    console.error('Direct print error:', err);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to trigger printer',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                });
        }

        function openPaymentModal(billId) {
            const bill = pendingBills.find(b => b.id === billId);
            if (!bill) return;

            selectedBillId = billId;
            selectedPaymentMethod = 'cash';

            if (bill.order_type === 'take_away') {
                document.getElementById('modal-table-label').innerText = 'Complete payment for Take Away • Token: ' + bill.token_number;
            } else if (bill.order_type === 'online') {
                document.getElementById('modal-table-label').innerText = 'Complete payment for Online Order • ' + (bill.platform_order_number || bill.token_number);
            } else {
                document.getElementById('modal-table-label').innerText = 'Complete payment for Table ' + bill.table_number;
            }
            document.getElementById('modal-amount-label').innerText = parseFloat(bill.grand_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
            
            // Reset discount fields
            document.getElementById('modal-discount-input').value = 0;
            document.getElementById('modal-discount-amount-label').innerText = '0.000 ' + currencyCode;
            document.getElementById('modal-net-payable-label').innerText = parseFloat(bill.grand_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;

            // Pre-fill customer loyalty fields from order/bill if already collected (e.g. by Waiter App)
            document.getElementById('modal-cust-mobile').value = bill.customer_mobile || '';
            document.getElementById('modal-cust-name').value = bill.customer_name || '';
            document.getElementById('modal-cust-gender').value = '';
            document.getElementById('modal-loyalty-info').style.display = 'none';
            customerLoyaltyData = null;
            if ((bill.customer_mobile || '').trim().length >= 4) {
                lookupCustomerLoyalty();
            }

            // Reset button highlights
            document.querySelectorAll('.pay-method-btn').forEach(btn => btn.classList.remove('selected'));

            // Reset split section
            const splitSection = document.getElementById('modal-split-section');
            if (splitSection) {
                splitSection.style.display = 'none';
            }
            if (document.getElementById('modal-split-cash')) document.getElementById('modal-split-cash').value = '0.000';
            if (document.getElementById('modal-split-card')) document.getElementById('modal-split-card').value = '0.000';
            if (document.getElementById('modal-split-qr')) document.getElementById('modal-split-qr').value = '0.000';
            if (document.getElementById('modal-split-online')) document.getElementById('modal-split-online').value = '0.000';

            // Provider and method selection
            if (bill.order_type === 'online') {
                const onlineBtn = document.getElementById('modal-pay-btn-online');
                selectPaymentMethod('online', onlineBtn || document.querySelector('.pay-method-btn'));
                if (bill.platform_id && document.getElementById('modal-online-platform-select')) {
                    document.getElementById('modal-online-platform-select').value = bill.platform_id;
                }
            } else {
                const cashBtn = document.getElementById('modal-pay-btn-cash');
                selectPaymentMethod('cash', cashBtn || document.querySelector('.pay-method-btn'));
            }

            document.getElementById('payment-modal').style.display = 'flex';
        }

        function getCurrentNetPayable() {
            if (!selectedBillId) return 0;
            const bill = pendingBills.find(b => b.id === selectedBillId);
            if (!bill) return 0;
            const grandTotal = parseFloat(bill.grand_total) || 0;
            const discountInput = document.getElementById('modal-discount-input');
            let discountPercent = parseFloat(discountInput.value) || 0;
            discountPercent = Math.max(0, Math.min(100, discountPercent));
            const discountAmount = grandTotal * (discountPercent / 100);
            return Math.max(0, grandTotal - discountAmount);
        }

        function autoBalanceSplit() {
            const net = getCurrentNetPayable();
            const decimals = window.PRICE_DECIMALS || 3;
            const cash = parseFloat(document.getElementById('modal-split-cash').value) || 0;
            const card = parseFloat(document.getElementById('modal-split-card').value) || 0;
            const qr = parseFloat(document.getElementById('modal-split-qr').value) || 0;
            const online = parseFloat(document.getElementById('modal-split-online')?.value || 0) || 0;
            
            const remaining = Math.max(0, net - (cash + card + qr + online));
            if (remaining > 0) {
                if (cash === 0 && card === 0 && qr === 0 && online === 0) {
                    document.getElementById('modal-split-cash').value = net.toFixed(decimals);
                } else if (online === 0 && (cash > 0 || card > 0 || qr > 0)) {
                    document.getElementById('modal-split-online').value = remaining.toFixed(decimals);
                } else if (qr === 0 && (cash > 0 || card > 0)) {
                    document.getElementById('modal-split-qr').value = remaining.toFixed(decimals);
                } else if (card === 0) {
                    document.getElementById('modal-split-card').value = remaining.toFixed(decimals);
                } else {
                    document.getElementById('modal-split-cash').value = (cash + remaining).toFixed(decimals);
                }
            }
            updateSplitTotals();
        }

        function toggleModalOnlineProviderVisibility() {
            const onlineSec = document.getElementById('modal-online-provider-section');
            if (!onlineSec) return;
            const splitOnlineVal = parseFloat(document.getElementById('modal-split-online')?.value || 0) || 0;
            const show = (selectedPaymentMethod === 'online') || (selectedPaymentMethod === 'split' && splitOnlineVal > 0);
            onlineSec.style.display = show ? 'block' : 'none';
        }

        function onSplitAmountChanged() {
            updateSplitTotals();
            toggleModalOnlineProviderVisibility();
        }

        function updateSplitTotals() {
            const decimals = window.PRICE_DECIMALS || 3;
            const net = getCurrentNetPayable();
            const cash = parseFloat(document.getElementById('modal-split-cash').value) || 0;
            const card = parseFloat(document.getElementById('modal-split-card').value) || 0;
            const qr = parseFloat(document.getElementById('modal-split-qr').value) || 0;
            const online = parseFloat(document.getElementById('modal-split-online')?.value || 0) || 0;
            
            const entered = cash + card + qr + online;
            const remaining = net - entered;
            
            const enteredLabel = document.getElementById('modal-split-entered-label');
            const remainingLabel = document.getElementById('modal-split-remaining-label');
            
            if (enteredLabel) enteredLabel.innerText = entered.toFixed(decimals) + ' ' + currencyCode;
            if (remainingLabel) {
                remainingLabel.innerText = remaining.toFixed(decimals) + ' ' + currencyCode;
                if (Math.abs(remaining) < 0.001) {
                    remainingLabel.style.color = '#10b981';
                    remainingLabel.innerHTML = `0.000 ${currencyCode} <span style="font-size:11px;">✓ Balanced</span>`;
                } else if (remaining > 0) {
                    remainingLabel.style.color = '#ef4444';
                } else {
                    remainingLabel.style.color = '#f59e0b';
                }
            }
        }

        function calculateDiscountedTotal() {
            if (!selectedBillId) return;
            const bill = pendingBills.find(b => b.id === selectedBillId);
            if (!bill) return;

            const grandTotal = parseFloat(bill.grand_total);
            const discountInput = document.getElementById('modal-discount-input');
            let discountPercent = parseFloat(discountInput.value) || 0;

            // Constrain between 0 and 100
            if (discountPercent < 0) {
                discountPercent = 0;
                discountInput.value = 0;
            } else if (discountPercent > 100) {
                discountPercent = 100;
                discountInput.value = 100;
            }

            const discountAmount = grandTotal * (discountPercent / 100);
            const netPayable = grandTotal - discountAmount;

            document.getElementById('modal-discount-amount-label').innerText = discountAmount.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;
            document.getElementById('modal-net-payable-label').innerText = netPayable.toFixed(window.PRICE_DECIMALS || 3) + ' ' + currencyCode;

            if (selectedPaymentMethod === 'split') {
                updateSplitTotals();
            }
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').style.display = 'none';
        }

        function selectPaymentMethod(method, element) {
            selectedPaymentMethod = method;
            document.querySelectorAll('.pay-method-btn').forEach(btn => btn.classList.remove('selected'));
            if (element) element.classList.add('selected');

            const splitSection = document.getElementById('modal-split-section');
            if (splitSection) {
                if (method === 'split') {
                    splitSection.style.display = 'block';
                    autoBalanceSplit();
                } else {
                    splitSection.style.display = 'none';
                }
            }
            toggleModalOnlineProviderVisibility();
        }

        function confirmPayment() {
            if (!selectedBillId) return;

            const discountPercent = parseFloat(document.getElementById('modal-discount-input').value) || 0;
            const customerName = document.getElementById('modal-cust-name').value.trim();
            const customerMobile = document.getElementById('modal-cust-mobile').value.trim();
            const gender = document.getElementById('modal-cust-gender').value;
            const splitOnlineInput = parseFloat(document.getElementById('modal-split-online')?.value || 0) || 0;
            const shouldAttachPlatform = (selectedPaymentMethod === 'online') || (selectedPaymentMethod === 'split' && splitOnlineInput > 0);
            const platformId = shouldAttachPlatform
                ? (parseInt(document.getElementById('modal-online-platform-select')?.value || 0) || null)
                : null;

            const payload = { 
                payment_method: selectedPaymentMethod,
                discount_percent: discountPercent,
                customer_name: customerName,
                customer_mobile: customerMobile,
                gender: gender,
                platform_id: platformId
            };

            if (selectedPaymentMethod === 'split') {
                const net = getCurrentNetPayable();
                const cash = parseFloat(document.getElementById('modal-split-cash').value) || 0;
                const card = parseFloat(document.getElementById('modal-split-card').value) || 0;
                const qr = parseFloat(document.getElementById('modal-split-qr').value) || 0;
                const online = parseFloat(document.getElementById('modal-split-online')?.value || 0) || 0;
                const totalEntered = cash + card + qr + online;
                const diff = Math.abs(net - totalEntered);
                
                if (diff > 0.005) {
                    Swal.fire({
                        title: 'Split Balance Mismatch',
                        html: `
                            <div style="font-size: 13.5px; text-align: left; line-height: 1.6;">
                                <p>Total Net Payable is: <strong>${net.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong></p>
                                <p>Total Entered amounts: <strong>${totalEntered.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong></p>
                                <p style="color: #ef4444; font-weight: 700; margin-top: 8px;">
                                    ${totalEntered < net ? `Remaining to collect: ${(net - totalEntered).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}` : `Overpaid by: ${(totalEntered - net).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}`}
                                </p>
                                <p style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">Please adjust Cash, Card, QR, or Online amounts so they match the total.</p>
                            </div>
                        `,
                        icon: 'warning'
                    });
                    return;
                }

                payload.cash_amount = cash;
                payload.card_amount = card;
                payload.qr_amount = qr;
                payload.online_amount = online;
            }

            fetch(basePath + '/pay/' + selectedBillId, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closePaymentModal();
                    fetchBills(); // Refresh list
                    fetchSummary(); // Refresh summary totals
                    fetchCustomers(); // Refresh customer loyalty directory list
                    if (typeof loadCounterTransactionsReport === 'function') {
                        loadCounterTransactionsReport();
                    }
                } else {
                    Swal.fire({ title: 'Payment Failed', text: data.error || 'Failed to process payment.', icon: 'error' });
                }
            })
            .catch(err => {
                console.error('Error confirming payment:', err);
                Swal.fire({ title: 'Error', text: 'An unexpected network error occurred.', icon: 'error' });
            });
        }

        function lookupCustomerLoyalty() {
            const mobile = document.getElementById('modal-cust-mobile').value.trim();
            const loyaltyInfoDiv = document.getElementById('modal-loyalty-info');
            
            if (mobile.length < 4) {
                loyaltyInfoDiv.style.display = 'none';
                customerLoyaltyData = null;
                return;
            }

            fetch(basePath + '/customer/lookup?mobile=' + encodeURIComponent(mobile))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.exists) {
                        customerLoyaltyData = data;
                        document.getElementById('modal-cust-name').value = data.customer.name;
                        document.getElementById('modal-cust-gender').value = data.customer.gender || '';
                        
                        loyaltyInfoDiv.innerHTML = `
                            ⭐ <strong>Loyalty Member</strong><br>
                            Total Spent: <strong>${parseFloat(data.total_spent).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong><br>
                            Total Discount: <strong>${parseFloat(data.total_discount).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong><br>
                            Visits: <strong>${data.visit_count} visit${data.visit_count > 1 ? 's' : ''}</strong><br>
                            <span style="font-size:10px; color:#818cf8; text-decoration:underline; font-weight:600; display:inline-block; margin-top:4px;">👁️ Click to view visit history</span>
                        `;
                        loyaltyInfoDiv.style.display = 'block';
                    } else {
                        customerLoyaltyData = null;
                        loyaltyInfoDiv.style.display = 'none';
                    }
                })
                .catch(err => console.error('Error looking up customer loyalty:', err));
        }

        function showVisitHistory() {
            if (!customerLoyaltyData || !customerLoyaltyData.visits || customerLoyaltyData.visits.length === 0) return;
            
            let tableHtml = `
                <div style="max-height: 250px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--card-border); color:var(--text-muted);">
                                <th style="padding: 8px 5px;">Date</th>
                                <th style="padding: 8px 5px;">Payment</th>
                                <th style="padding: 8px 5px; text-align: right;">Discount</th>
                                <th style="padding: 8px 5px; text-align: right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            customerLoyaltyData.visits.forEach(v => {
                const dateStr = new Date(v.created_at).toLocaleDateString([], { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
                const amount = parseFloat(v.grand_total).toFixed(window.PRICE_DECIMALS || 3);
                const discount = parseFloat(v.discount_amount || 0).toFixed(window.PRICE_DECIMALS || 3);
                const payLabel = v.payment_method === 'cash' ? '💵 Cash' : (v.payment_method === 'card' ? '💳 Card' : '📱 QR Pay');
                tableHtml += `
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <td style="padding: 8px 5px;">${dateStr}</td>
                        <td style="padding: 8px 5px;">${payLabel}</td>
                        <td style="padding: 8px 5px; text-align: right; color:var(--accent-orange);">${discount} ${currencyCode}</td>
                        <td style="padding: 8px 5px; text-align: right; font-weight:700; color:var(--accent-green);">${amount} ${currencyCode}</td>
                    </tr>
                `;
            });
            
            tableHtml += `
                        </tbody>
                    </table>
                </div>
            `;
            
            Swal.fire({
                title: 'Customer Visit History',
                html: tableHtml,
                confirmButtonColor: '#6366f1',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            });
        }

        function deleteBill(billId) {
            Swal.fire({
                title: 'Delete Bill?',
                text: 'Are you sure you want to delete this bill? This will reopen the table order for editing.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, delete & reopen',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/bills/delete/' + billId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'The bill has been deleted, and the table order is now active.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                                fetchBills();
                                fetchSummary(); // Refresh summary totals
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Failed to delete bill.',
                                    icon: 'error',
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                            }
                        })
                        .catch(err => console.error('Error deleting bill:', err));
                }
            });
        }

        function mergeBills(tableNumber) {
            Swal.fire({
                title: 'Merge Bills?',
                text: 'Are you sure you want to merge all pending bills for Table T' + tableNumber + ' into one single bill?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, merge them',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/bills/merge/' + tableNumber, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Merged!',
                                    text: 'All bills for Table T' + tableNumber + ' have been merged successfully.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                                fetchBills();
                                fetchSummary(); // Refresh summary totals
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Failed to merge bills.',
                                    icon: 'error',
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                            }
                        })
                        .catch(err => console.error('Error merging bills:', err));
                }
            });
        }

        window.summaryActivePreset = 'current';

        function computeCounterShiftWindow(preset) {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            const formatDate = d => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
            const cfg = window.SHOP_SHIFT || { start_time: '15:00', end_time: '04:00', start_minutes: 900, end_minutes: 240, is_overnight: true };

            let fromDateStr = '';
            let toDateStr = '';
            let fromTimeStr = cfg.start_time || '15:00';
            let toTimeStr = cfg.end_time || '04:00';
            const curMin = now.getHours() * 60 + now.getMinutes();

            if (preset === 'current' || preset === 'yesterday_shift') {
                const startD = new Date(now);
                const endD = new Date(now);
                if (cfg.is_overnight) {
                    if (curMin >= cfg.start_minutes) {
                        endD.setDate(endD.getDate() + 1);
                    } else {
                        startD.setDate(startD.getDate() - 1);
                    }
                }
                if (preset === 'yesterday_shift') {
                    startD.setDate(startD.getDate() - 1);
                    endD.setDate(endD.getDate() - 1);
                }
                fromDateStr = formatDate(startD);
                toDateStr = formatDate(endD);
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
            return { fromDateStr, toDateStr, fromTimeStr, toTimeStr };
        }

        function applyShiftPresetStyles(selector, activeId) {
            document.querySelectorAll(selector).forEach(b => {
                b.classList.remove('active');
                b.style.borderColor = 'var(--card-border)';
                b.style.background = 'transparent';
                b.style.color = 'var(--text-muted)';
            });
            if (!activeId) return;
            const activeBtn = document.getElementById(activeId);
            if (activeBtn) {
                activeBtn.classList.add('active');
                activeBtn.style.borderColor = '#6366f1';
                activeBtn.style.background = 'rgba(99,102,241,0.16)';
                activeBtn.style.color = document.body.classList.contains('light-theme') ? '#4338ca' : '#818cf8';
            }
        }

        function setSummaryShiftPreset(preset) {
            if (preset === 'custom') {
                window.summaryActivePreset = 'custom';
                applyShiftPresetStyles('.btn-shift-preset-summary', null);
                fetchSummary();
                return;
            }
            window.summaryActivePreset = preset;
            const win = computeCounterShiftWindow(preset);
            const fromDateEl = document.getElementById('summary-start-date');
            const toDateEl = document.getElementById('summary-end-date');
            const fromTimeEl = document.getElementById('summary-start-time');
            const toTimeEl = document.getElementById('summary-end-time');
            if (fromDateEl) fromDateEl.value = win.fromDateStr;
            if (toDateEl) toDateEl.value = win.toDateStr;
            if (fromTimeEl) fromTimeEl.value = win.fromTimeStr;
            if (toTimeEl) toTimeEl.value = win.toTimeStr;

            applyShiftPresetStyles('.btn-shift-preset-summary', 'btn-preset-summary-' + preset.replace('_', '-'));
            fetchSummary();
        }

        function fetchSummary() {
            const startDateEl = document.getElementById('summary-start-date');
            const endDateEl = document.getElementById('summary-end-date');
            const startTimeEl = document.getElementById('summary-start-time');
            const endTimeEl = document.getElementById('summary-end-time');
            if (!startDateEl || !endDateEl) return;

            const cfg = window.SHOP_SHIFT || { start_time: '15:00', end_time: '04:00' };
            const startDate = startDateEl.value;
            const endDate = endDateEl.value;
            const startTime = startTimeEl ? (startTimeEl.value || cfg.start_time || '15:00') : '';
            const endTime = endTimeEl ? (endTimeEl.value || cfg.end_time || '04:00') : '';

            const qs = new URLSearchParams({
                start_date: startDate,
                end_date: endDate,
                start_time: startTime,
                end_time: endTime,
                preset: window.summaryActivePreset || 'current'
            });

            fetch(basePath + '/summary?' + qs.toString())
                .then(res => res.json())
                .then(data => {
                    const sum = data.summary;
                    const cur = currencyCode;
                    const dec = window.PRICE_DECIMALS || 3;

                    const periodBadge = document.getElementById('summary-period-badge');
                    if (periodBadge && data.range && data.range.start_datetime && data.range.end_datetime) {
                        periodBadge.textContent = '📅 ' + data.range.start_datetime + ' → ' + data.range.end_datetime;
                    }
                    
                    document.getElementById('summary-cash-total').innerText = parseFloat(sum.cash_total || 0).toFixed(dec) + ' ' + cur;
                    document.getElementById('summary-card-total').innerText = parseFloat(sum.card_total || 0).toFixed(dec) + ' ' + cur;
                    document.getElementById('summary-qr-total').innerText = parseFloat(sum.qr_total || 0).toFixed(dec) + ' ' + cur;
                    if (document.getElementById('summary-online-received-total')) {
                        const onlineRec = (sum.online_received_total !== undefined && sum.online_received_total !== null) ? sum.online_received_total : (sum.online_total || 0);
                        document.getElementById('summary-online-received-total').innerText = parseFloat(onlineRec).toFixed(dec) + ' ' + cur;
                    }
                    document.getElementById('summary-grand-total').innerText = parseFloat(sum.grand_total || 0).toFixed(dec) + ' ' + cur;
                    document.getElementById('summary-refund-total').innerText = parseFloat(sum.refund_total || 0).toFixed(dec) + ' ' + cur;
                    const actualVal = (sum.actual_total !== undefined && sum.actual_total !== null) ? sum.actual_total : (sum.grand_total || 0);
                    document.getElementById('summary-actual-total').innerText = parseFloat(actualVal).toFixed(dec) + ' ' + cur;
                    
                    document.getElementById('summary-takeaway-total').innerText = parseFloat(sum.takeaway_total || 0).toFixed(dec) + ' ' + cur;
                    document.getElementById('summary-online-total').innerText = parseFloat(sum.online_total || 0).toFixed(dec) + ' ' + cur;
                    
                    const badge = document.getElementById('summary-user-badge');
                    const breakdownContainer = document.getElementById('admin-breakdown-container');
                    const onlineBreakdownContainer = document.getElementById('online-breakdown-container');
                    
                    if (data.role === 'admin') {
                        badge.innerText = 'Admin View (All Cashiers)';
                        badge.style.background = 'rgba(168, 85, 247, 0.1)';
                        badge.style.color = '#c084fc';
                        badge.style.borderColor = 'rgba(168, 85, 247, 0.2)';
                        
                        // Show breakdown
                        breakdownContainer.style.display = 'block';
                        
                        const tbody = document.getElementById('breakdown-table-body');
                        if (data.breakdown && data.breakdown.length > 0) {
                            let rows = '';
                            data.breakdown.forEach(row => {
                                rows += `
                                    <tr style="border-bottom: 1px solid var(--card-border);">
                                        <td style="padding: 12px 10px; font-weight:600; text-align:left;">${escapeHtml(row.cashier_name)}</td>
                                        <td style="padding: 12px 10px; text-align:right;" class="price-text">${parseFloat(row.cash_total).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                        <td style="padding: 12px 10px; text-align:right;" class="price-text">${parseFloat(row.card_total).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                        <td style="padding: 12px 10px; text-align:right;" class="price-text">${parseFloat(row.qr_total).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                        <td style="padding: 12px 10px; text-align:right; color:#f472b6;" class="price-text">${parseFloat(row.online_total || 0).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                        <td style="padding: 12px 10px; text-align:right; font-weight:700; color:var(--accent-green);" class="price-text">${parseFloat(row.grand_total).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    </tr>
                                `;
                            });
                            tbody.innerHTML = rows;
                        } else {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:15px; color:var(--text-muted); font-size:13px;">No cashier collections recorded for this date.</td>
                                </tr>
                            `;
                        }
                    } else {
                        badge.innerText = 'My Shift Only';
                        badge.style.background = 'rgba(16, 185, 129, 0.1)';
                        badge.style.color = 'var(--accent-green)';
                        badge.style.borderColor = 'rgba(16, 185, 129, 0.2)';
                        
                        breakdownContainer.style.display = 'none';
                    }

                    // Always show online breakdown if there is data, or show empty state if requested
                    if (sum.online_breakdown && sum.online_breakdown.length > 0) {
                        onlineBreakdownContainer.style.display = 'block';
                        const onlineTbody = document.getElementById('online-breakdown-table-body');
                        const onlineTfoot = document.getElementById('online-breakdown-table-foot');
                        let rows = '';
                        sum.online_breakdown.forEach(row => {
                            const foodSub = parseFloat(row.food_subtotal || row.total || 0);
                            const delFee = parseFloat(row.delivery_fee || 0);
                            const disc = parseFloat(row.discount_amount || 0);
                            const tax = parseFloat(row.tax_amount || 0);
                            const servFee = parseFloat(row.service_fee || 0);
                            const netRev = parseFloat(row.net_total || row.total || 0);

                            rows += `
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <td style="padding: 10px 10px; font-weight:600; text-align:left; color: #f472b6;">${escapeHtml(row.platform_name)}</td>
                                    <td style="padding: 10px 10px; text-align:right; font-weight:600;">${row.order_count}</td>
                                    <td style="padding: 10px 10px; text-align:right;" class="price-text">${foodSub.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 10px 10px; text-align:right; color:#a855f7;" class="price-text">${servFee > 0 ? '+' + servFee.toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 10px 10px; text-align:right; color:#38bdf8;" class="price-text">${delFee > 0 ? '+' + delFee.toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 10px 10px; text-align:right; color:#ef4444;" class="price-text">${disc > 0 ? '-' + disc.toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 10px 10px; text-align:right; color:var(--accent-orange);" class="price-text">${tax.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 10px 10px; font-weight:700; text-align:right; color:var(--accent-green);" class="price-text">${netRev.toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                </tr>
                            `;
                        });
                        onlineTbody.innerHTML = rows;

                        if (sum.online_summary && onlineTfoot) {
                            const os = sum.online_summary;
                            onlineTfoot.innerHTML = `
                                <tr>
                                    <td style="padding: 12px 10px; text-align:left; font-weight:800; color:var(--text-color);">Total Online</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800;">${os.order_count}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800;" class="price-text">${parseFloat(os.food_subtotal).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800; color:#a855f7;" class="price-text">${parseFloat(os.service_fee) > 0 ? '+' + parseFloat(os.service_fee).toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800; color:#38bdf8;" class="price-text">${parseFloat(os.delivery_fee) > 0 ? '+' + parseFloat(os.delivery_fee).toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800; color:#ef4444;" class="price-text">${parseFloat(os.discount_amount) > 0 ? '-' + parseFloat(os.discount_amount).toFixed(window.PRICE_DECIMALS || 3) : '0.000'} ${cur}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800; color:var(--accent-orange);" class="price-text">${parseFloat(os.tax_amount).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                    <td style="padding: 12px 10px; text-align:right; font-weight:800; color:var(--accent-green);" class="price-text">${parseFloat(os.net_total).toFixed(window.PRICE_DECIMALS || 3)} ${cur}</td>
                                </tr>
                            `;
                        } else if (onlineTfoot) {
                            onlineTfoot.innerHTML = '';
                        }
                    } else {
                        onlineBreakdownContainer.style.display = 'none';
                    }
                })
                .catch(err => console.error('Error fetching summary:', err));
        }

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function fetchCustomers() {
            fetch(basePath + '/customers')
                .then(res => res.json())
                .then(data => {
                    // Destroy DataTable instance if already exists
                    if ($.fn.DataTable.isDataTable('#cashier-customers-table')) {
                        $('#cashier-customers-table').DataTable().destroy();
                    }

                    const tbody = document.getElementById('customers-table-body');
                    window.counterCustomersData = data.customers || [];
                    if (data.customers && data.customers.length > 0) {
                        let html = '';
                        data.customers.forEach(c => {
                            const dateStr = new Date(c.created_at).toLocaleDateString([], { year: 'numeric', month: 'short', day: 'numeric' });
                            const spent = parseFloat(c.total_spent).toFixed(window.PRICE_DECIMALS || 3);
                            const discount = parseFloat(c.total_discount || 0).toFixed(window.PRICE_DECIMALS || 3);
                            const genderLabel = c.gender ? c.gender : '<span style="color:var(--text-muted); font-style:italic;">Not Specified</span>';
                            
                            html += `
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <td style="padding: 12px 15px; font-weight:600; text-align:left;">${escapeHtml(c.name)}</td>
                                    <td style="padding: 12px 15px; text-align:left;">${escapeHtml(c.mobile)}</td>
                                    <td style="padding: 12px 15px; text-align:left; font-size: 13px;">${genderLabel}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:600;">${c.visit_count}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:700; color:var(--accent-green);" class="price-text">${spent} ${currencyCode}</td>
                                    <td style="padding: 12px 15px; text-align:right; font-weight:700; color:var(--accent-red);" class="price-text">${discount} ${currencyCode}</td>
                                    <td style="padding: 12px 15px; text-align:right; color:var(--text-muted); font-size:13px;">${dateStr}</td>
                                </tr>
                            `;
                        });
                        tbody.innerHTML = html;
                    } else {
                        tbody.innerHTML = '';
                    }

                    // Initialize DataTable
                    $('#cashier-customers-table').DataTable({
                        order: [[4, 'desc']], // sort by total spent desc
                        pageLength: 10,
                        destroy: true,
                        dom: '<"dt-header"f>rt<"dt-footer"ip>',
                        language: {
                            search: "",
                            searchPlaceholder: "Search customers..."
                        }
                    });
                })
                .catch(err => console.error('Error fetching customers list:', err));
        }

        function exportCounterCustomersExcel() {
            const rows = window.counterCustomersData || [];
            if (!rows.length) {
                Swal.fire('No Data', 'No registered customers found to export.', 'warning');
                return;
            }
            const dec = window.PRICE_DECIMALS || 3;
            const wsData = [
                ['REGISTERED CUSTOMERS (LOYALTY DIRECTORY)'],
                ['Generated At:', new Date().toLocaleString()],
                ['Total Customers:', rows.length],
                [],
                ['Customer Name', 'Mobile Number', 'Gender', 'Total Visits', 'Total Spent (' + currencyCode + ')', 'Total Discount (' + currencyCode + ')', 'Signup Date']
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

        function exportCounterCustomersVcard() {
            window.location.href = basePath + '/customers/export-vcard';
        }

        <?php if (!$pendingApproval): ?>
        // Start polling
        fetchBills();
        fetchEngagedTables();
        fetchSummary();
        fetchCustomers();
        fetchCounterItems();
        fetchTakeawayDeliveryQueue();
        fetchDeliveryRequests();
        fetchActiveOnlineOrders();
        fetchCompletedTakeaways();
        
        setInterval(fetchBills, 4000);
        setInterval(fetchEngagedTables, 4000);
        setInterval(() => fetchTakeawayDeliveryQueue(true), 4000);
        setInterval(fetchDeliveryRequests, 5000);
        setInterval(fetchActiveOnlineOrders, 4000);
        setInterval(fetchCompletedTakeaways, 8000);
        setInterval(() => fetchPendingRefunds(true), 5000);
        setInterval(fetchSummary, 10000);
        setInterval(() => {
            const allTransSec = document.getElementById('section-all-transactions');
            if (allTransSec && allTransSec.style.display !== 'none') {
                loadCounterTransactionsReport(true);
            }
        }, 6000);

        let currentPendingRefunds = {};

        function resetRefundsLiveDates() {
            const startInput = document.getElementById('refunds-live-start-date');
            const endInput = document.getElementById('refunds-live-end-date');
            if (startInput) startInput.value = '';
            if (endInput) endInput.value = '';
            fetchPendingRefunds(false);
        }

        function fetchPendingRefunds(isBackgroundPoll = false) {
            const startInput = document.getElementById('refunds-live-start-date');
            const endInput = document.getElementById('refunds-live-end-date');
            const startDate = startInput ? startInput.value : '';
            const endDate = endInput ? endInput.value : '';

            let url = `${basePath}/refunds/pending?_=${Date.now()}`;
            if (startDate && endDate) {
                url += `&start=${encodeURIComponent(startDate)}&end=${encodeURIComponent(endDate)}`;
            }

            fetch(url, { cache: 'no-store' })
                .then(res => res.json())
                .then(data => {
                    const refunds = data.refunds || [];
                    const nextJson = JSON.stringify(refunds);

                    if (isBackgroundPoll && window.lastPendingRefundsJson && nextJson === window.lastPendingRefundsJson) {
                        return;
                    }

                    const searchInput = document.querySelector('#takeaway-refunds-table_filter input');
                    if (isBackgroundPoll && searchInput && document.activeElement === searchInput) {
                        return;
                    }

                    window.lastPendingRefundsJson = nextJson;
                    lastPendingRefundsJson = nextJson;
                    renderPendingRefundsTable(refunds);
                })
                .catch(err => console.error('Error fetching refunds:', err));
        }

        function renderPendingRefundsTable(refunds) {
            let prevSearch = '';
            let prevPage = 0;
            if ($.fn.DataTable.isDataTable('#takeaway-refunds-table')) {
                try {
                    const dt = $('#takeaway-refunds-table').DataTable();
                    prevSearch = dt.search();
                    prevPage = dt.page();
                    dt.destroy();
                } catch(e) {}
            }

            const badge = document.getElementById('refund-badge');
            const countEl = document.getElementById('refunds-live-count');
            if (countEl) countEl.innerText = refunds.length;

            if (refunds.length > 0) {
                if (badge) {
                    badge.innerText = refunds.length;
                    badge.style.display = 'inline-block';
                }
            } else {
                if (badge) badge.style.display = 'none';
            }

            const tbody = document.getElementById('takeaway-refunds-body');
            if (!tbody) return;

            currentPendingRefunds = {};

            if (refunds.length === 0) {
                tbody.innerHTML = '';
                takeawayRefundsTable = $('#takeaway-refunds-table').DataTable({
                    destroy: true,
                    dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                    pageLength: 15,
                    lengthMenu: [[15, 30, 50, -1], [15, 30, 50, "All"]],
                    lengthChange: true,
                    language: {
                        search: "",
                        searchPlaceholder: "Search cancel list...",
                        lengthMenu: "Show _MENU_ entries",
                        emptyTable: "No cancelled items pending refund."
                    },
                    columnDefs: [
                        { targets: 5, orderable: false, className: 'dt-right' }
                    ]
                });
                return;
            }

            let html = '';
            refunds.forEach(r => {
                currentPendingRefunds[r.order_id] = r;
                const dateStr = r.created_at ? new Date(r.created_at.replace(' ', 'T')).toLocaleString([], { hour: '2-digit', minute: '2-digit', month: 'short', day: 'numeric' }) : '-';
                const rawSortTime = r.created_at || '';

                html += `
                    <tr style="border-bottom: 1px solid var(--card-border); cursor:pointer; transition: background 0.2s;" onmouseover="this.style.background='rgba(99,102,241,0.05)'" onmouseout="this.style.background='transparent'" onclick="openRefundModal(${r.order_id})">
                        <td style="padding: 12px 10px; font-weight:800; font-size:18px; color:var(--text-color);">${escapeHtml(r.token_number || '-')}</td>
                        <td style="padding: 12px 10px; font-size: 13px; color: var(--text-muted);" data-order="${escapeHtml(rawSortTime)}">${escapeHtml(dateStr)}</td>
                        <td style="padding: 12px 10px; font-weight:600;">${escapeHtml(r.customer_name || '-')}</td>
                        <td style="padding: 12px 10px; font-weight:600;">${escapeHtml(r.customer_mobile || '-')}</td>
                        <td style="padding: 12px 10px; font-weight:700; color:#ef4444;" class="price-text">${r.total_refund_amount} ${currencyCode}</td>
                        <td style="padding: 12px 10px; text-align:right;">
                            <button class="btn-pay" onclick="event.stopPropagation(); openRefundModal(${r.order_id})" style="background:#6366f1; border:none; color:white; padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer;">View Details</button>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;

            takeawayRefundsTable = $('#takeaway-refunds-table').DataTable({
                destroy: true,
                dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                pageLength: 15,
                lengthMenu: [[15, 30, 50, -1], [15, 30, 50, "All"]],
                lengthChange: true,
                language: {
                    search: "",
                    searchPlaceholder: "Search cancel list...",
                    lengthMenu: "Show _MENU_ entries",
                    emptyTable: "No cancelled items pending refund."
                },
                order: [[1, "desc"]],
                columnDefs: [
                    { targets: 5, orderable: false, className: 'dt-right' }
                ]
            });

            if (prevSearch) {
                takeawayRefundsTable.search(prevSearch).draw(false);
            }
            if (prevPage && prevPage < takeawayRefundsTable.page.info().pages) {
                takeawayRefundsTable.page(prevPage).draw(false);
            }
        }

        function openRefundModal(orderId) {
            const order = currentPendingRefunds[orderId];
            if (!order) return;
            
            document.getElementById('refund-token-display').innerText = order.token_number;
            document.getElementById('refund-total-display').innerText = order.total_refund_amount + ' ' + currencyCode;
            
            let html = '<table style="width:100%; border-collapse:collapse; margin-bottom:10px;">';
            order.items.forEach(item => {
                html += `
                    <tr style="border-bottom: 1px solid var(--card-border);">
                        <td style="padding:10px;">
                            <div style="font-weight:600; font-size:15px;">${escapeHtml(item.product_name)} x ${item.quantity}</div>
                            <div style="font-size:12px; color:var(--text-muted);">KOT: ${escapeHtml(item.kot_number)}</div>
                        </td>
                        <td style="padding:10px; text-align:right; font-weight:700; color:#ef4444;">${parseFloat(item.refund_amount).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</td>
                    </tr>
                `;
            });
            html += '</table>';
            
            document.getElementById('refund-items-container').innerHTML = html;
            document.getElementById('process-order-refund-btn').onclick = function() { processRefundOrder(orderId); };
            document.getElementById('order-refund-modal').style.display = 'flex';
        }

        function closeRefundModal() {
            document.getElementById('order-refund-modal').style.display = 'none';
        }

        function processRefundUi(itemId) {
            Swal.fire({
                title: 'Process Refund',
                text: 'Did you pay back the customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Refunded',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/refunds/pay/' + itemId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({ icon: 'success', title: 'Refunded', showConfirmButton: false, timer: 1000, background: document.body.classList.contains('light-theme') ? '#fff' : '#111827', color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6' });
                                fetchPendingRefunds();
                            } else {
                                Swal.fire('Error', data.error || 'Failed to process refund', 'error');
                            }
                        });
                }
            });
        }

        function processRefundOrder(orderId) {
            Swal.fire({
                title: 'Process Order Refund?',
                text: "Are you sure you want to refund all cancelled items for this order?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Process Refund',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/refunds/pay-order/' + orderId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({ icon: 'success', title: 'Refunded', showConfirmButton: false, timer: 1000, background: document.body.classList.contains('light-theme') ? '#fff' : '#111827', color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6' });
                                closeRefundModal();
                                fetchPendingRefunds();
                            } else {
                                Swal.fire('Error', data.error || 'Failed to process refund', 'error');
                            }
                        });
                }
            });
        }

        function fetchActiveOnlineOrders() {
            fetch(basePath + '/online-orders/active')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const tbody = document.getElementById('online-active-body');
                        if (!tbody) return;
                        tbody.innerHTML = '';
                        if (data.orders.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:15px; color:var(--text-muted);">No active online orders.</td></tr>';
                        } else {
                            data.orders.forEach(o => {
                                let badgeColor = 'gray';
                                if (o.status === 'active') badgeColor = 'orange';
                                else if (o.status === 'closed') badgeColor = '#3b82f6';
                                else if (o.status === 'completed') badgeColor = '#10b981';
                                
                                let kotText = 'No KOT';
                                if (o.pending_items_count > 0) kotText = `<span style="color:var(--accent-orange); font-weight:bold;">Preparing (${o.pending_items_count} items)</span>`;
                                else if (o.kot_exists) kotText = `<span style="color:var(--accent-green); font-weight:bold;">Ready</span>`;
                                
                                let actionBtn = '';
                                if (o.kot_exists && o.pending_items_count == 0) {
                                    actionBtn = `<button class="btn-pay" onclick="markOnlineOrderCompleted(${o.id})" style="background:var(--accent-green); border:none; color:white; padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Mark Delivered</button>`;
                                } else if (!o.kot_exists) {
                                    actionBtn = `<button class="btn-pay" onclick="openOrderItemsModal(${o.id})" style="background:var(--card-border); border:none; color:var(--text-color); padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer; margin-right: 5px;">View</button>
                                                 <button class="btn-pay" onclick="cancelOnlineOrder(${o.id})" style="background:#ef4444; border:none; color:white; padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Delete</button>`;
                                } else {
                                    actionBtn = `<button class="btn-pay" onclick="openOrderItemsModal(${o.id})" style="background:var(--card-border); border:none; color:var(--text-color); padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer;">View</button>`;
                                }

                                const gross = parseFloat(o.gross_total || 0);
                                const servFee = parseFloat(o.service_fee || 0);
                                let feeBadges = '';
                                if (servFee > 0) {
                                    feeBadges += `<span style="font-size:10px; color:#a855f7; display:inline-block; margin-right:4px;">+Serv: ${servFee.toFixed(window.PRICE_DECIMALS || 3)}</span>`;
                                }
                                if (parseFloat(o.delivery_fee || 0) > 0) {
                                    feeBadges += `<span style="font-size:10px; color:#38bdf8; display:inline-block; margin-right:4px;">+Del: ${parseFloat(o.delivery_fee).toFixed(3)}</span>`;
                                }
                                if (parseFloat(o.discount_amount || 0) > 0) {
                                    feeBadges += `<span style="font-size:10px; color:#ef4444; display:inline-block; margin-right:4px;">-Disc: ${parseFloat(o.discount_amount).toFixed(3)}</span>`;
                                }
                                
                                tbody.innerHTML += `
                                    <tr style="border-bottom: 1px solid var(--card-border);">
                                        <td style="padding: 12px 10px; font-weight: 700;">${escapeHtml(o.token_number)} <br><span style="font-size:11px; color:var(--text-muted); font-weight:400;">${escapeHtml(o.platform_order_number || '')}</span></td>
                                        <td style="padding: 12px 10px; color:var(--text-muted);">${escapeHtml(o.platform_name || 'N/A')}</td>
                                        <td style="padding: 12px 10px; text-align: right;">
                                            <div style="font-weight: 700; color: var(--accent-green); font-size: 13.5px;">${gross.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</div>
                                            ${feeBadges ? `<div style="font-size: 10.5px; margin-top: 2px;">${feeBadges}</div>` : ''}
                                        </td>
                                        <td style="padding: 12px 10px;"><span style="background:${badgeColor}; color:white; padding:2px 8px; border-radius:4px; font-size:11px; font-weight:600; text-transform:uppercase;">${o.status === 'closed' ? 'CONFIRMED' : o.status}</span></td>
                                        <td style="padding: 12px 10px;">${kotText}</td>
                                        <td style="padding: 12px 10px; text-align:right;">${actionBtn}</td>
                                    </tr>
                                `;
                            });
                        }
                    }
                })
                .catch(err => console.error('Error fetching online orders:', err));
        }

        function markOnlineOrderCompleted(orderId) {
            Swal.fire({
                title: 'Mark Delivered?',
                text: "Handed over to delivery driver?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Yes, Delivered',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/order/online/complete/' + orderId, { method: 'POST' })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            fetchActiveOnlineOrders();
                        } else {
                            Swal.fire('Error', data.error || 'Failed', 'error');
                        }
                    });
                }
            });
        }


        function resetTakeawayLiveDates() {
            const startInput = document.getElementById('takeaway-live-start-date');
            const endInput = document.getElementById('takeaway-live-end-date');
            if (startInput) startInput.value = '';
            if (endInput) endInput.value = '';
            fetchTakeawayDeliveryQueue(false);
        }

        let deliveryRequestsTable = null;
        let lastNotifiedDisplayDelivIds = new Set();
        let isInitialDisplayDelivPoll = true;

        function playDisplayNotificationChime() {
            try {
                const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioContextClass) return;
                const ctx = new AudioContextClass();
                if (ctx.state === 'suspended') ctx.resume();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                const now = ctx.currentTime;
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(523.25, now);       // C5
                osc.frequency.setValueAtTime(659.25, now + 0.12); // E5
                osc.frequency.setValueAtTime(783.99, now + 0.24); // G5
                osc.frequency.setValueAtTime(1046.50, now + 0.36);// C6
                gain.gain.setValueAtTime(0.4, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.75);
                osc.start(now);
                osc.stop(now + 0.75);
            } catch (e) {}
        }

        function fetchDeliveryRequests(isManual = false) {
            fetch(basePath + '/delivery/requests?_=' + Date.now())
                .then(r => r.json())
                .then(data => {
                    const requests = data.requests || [];
                    
                    // Update badge count
                    const badge = document.getElementById('deliv-req-badge');
                    if (badge) {
                        const pendingOrLoc = requests.filter(r => r.status === 'location_received' || r.status === 'pending_confirmation');
                        if (pendingOrLoc.length > 0) {
                            badge.style.display = 'inline-block';
                            badge.innerText = pendingOrLoc.length;
                        } else {
                            badge.style.display = 'none';
                        }
                    }

                    // Check for newly confirmed orders with location_received
                    const locationReceivedList = requests.filter(r => r.status === 'location_received');
                    let newlyConfirmed = [];
                    locationReceivedList.forEach(order => {
                        if (!lastNotifiedDisplayDelivIds.has(order.id)) {
                            newlyConfirmed.push(order);
                        }
                    });

                    if (isInitialDisplayDelivPoll) {
                        isInitialDisplayDelivPoll = false;
                        locationReceivedList.forEach(order => lastNotifiedDisplayDelivIds.add(order.id));
                    } else if (newlyConfirmed.length > 0) {
                        newlyConfirmed.forEach(order => lastNotifiedDisplayDelivIds.add(order.id));
                        playDisplayNotificationChime();
                        const latestOrder = newlyConfirmed[0];
                        const custName = latestOrder.customer_name || 'Customer';
                        const token = latestOrder.token_number || latestOrder.order_id;
                        
                        Swal.fire({
                            icon: 'success',
                            title: `📍 Order Confirmed by Customer!`,
                            html: `
                                <div style="font-size:14px; text-align:center; padding:6px 0;">
                                    <div style="font-size:22px; font-weight:800; color:#38bdf8; margin-bottom:6px;">Token #${escapeHtml(token)}</div>
                                    <div style="font-weight:700; font-size:15px; margin-bottom:4px;">${escapeHtml(custName)} (${escapeHtml(latestOrder.customer_mobile)})</div>
                                    <div style="color:var(--text-muted); font-size:12.5px; margin-bottom:12px;">Customer has confirmed the order & shared delivery location.</div>
                                    <div style="background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.25); border-radius:10px; padding:10px; text-align:left; font-size:12.5px; line-height:1.4;">
                                        <strong>📍 Address:</strong> ${escapeHtml(latestOrder.customer_address || 'GPS Coordinates received')}
                                    </div>
                                </div>
                            `,
                            showCancelButton: true,
                            confirmButtonText: '🍳 Send to KOT Now',
                            cancelButtonText: 'View in Table',
                            confirmButtonColor: '#0284c7',
                            cancelButtonColor: '#64748b'
                        }).then(res => {
                            if (res.isConfirmed) {
                                sendDeliveryRequestToKot(latestOrder.id, token);
                            } else {
                                switchTakeawayTab('delivery-requests');
                            }
                        });
                    }

                    if ($.fn.DataTable.isDataTable('#delivery-requests-table')) {
                        $('#delivery-requests-table').DataTable().destroy();
                    }

                    const tbody = document.getElementById('delivery-requests-body');
                    if (!tbody) return;

                    if (requests.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:25px; color:var(--text-muted);">No active delivery requests at this moment.</td></tr>`;
                        return;
                    }

                    let html = '';
                    requests.forEach(r => {
                        const timeStr = r.order_created_at ? new Date(r.order_created_at.replace(' ', 'T')).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit', month:'short', day:'numeric'}) : '-';
                        const itemsSummary = (r.items || []).map(i => `${i.quantity}x ${escapeHtml(i.product_name)}`).join(', ') || 'Items';
                        const payBadge = r.payment_type === 'cod' 
                            ? `<span class="badge" style="background:rgba(245,158,11,0.15); color:#f59e0b; border:1px solid rgba(245,158,11,0.3); font-size:11px;">💵 COD: ${parseFloat(r.cod_amount || r.order_total).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span>`
                            : `<span class="badge" style="background:rgba(16,185,129,0.15); color:#10b981; border:1px solid rgba(16,185,129,0.3); font-size:11px;">✅ PAID</span>`;

                        let statusCol = '';
                        let actionCol = '';

                        if (r.status === 'pending_confirmation') {
                            statusCol = `
                                <div>
                                    <span class="badge" style="background:rgba(245,158,11,0.15); color:#f59e0b; border:1px solid rgba(245,158,11,0.3); padding:4px 8px; border-radius:6px; font-weight:700; font-size:11px;">⏳ Awaiting Customer Location</span>
                                    <div style="margin-top:6px; display:flex; gap:6px;">
                                        <button onclick="resendDeliveryWhatsApp('${escapeHtml(r.customer_mobile)}', '${escapeHtml(r.customer_name || '')}', '${escapeHtml(r.token_number || r.order_id)}', '${r.confirm_token}', ${parseFloat(r.order_total).toFixed(3)}, '${r.payment_type}')" style="background:rgba(37,211,102,0.15); border:1px solid #25D366; color:#25D366; padding:3px 8px; border-radius:6px; font-size:11px; font-weight:700; cursor:pointer;" title="Re-open WhatsApp Message">📲 WhatsApp</button>
                                        <button onclick="openManualAddressModal(${r.id}, '${escapeHtml(r.customer_address || '')}', '${escapeHtml(r.google_maps_link || '')}')" style="background:rgba(255,255,255,0.06); border:1px solid var(--card-border); color:var(--text-main); padding:3px 8px; border-radius:6px; font-size:11px; cursor:pointer;">✏️ Enter Location</button>
                                    </div>
                                </div>
                            `;
                            actionCol = `
                                <button onclick="sendDeliveryRequestToKot(${r.id}, '${escapeHtml(r.token_number || r.order_id)}')" style="background:rgba(255,255,255,0.08); border:1px solid var(--card-border); color:var(--text-muted); padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer;" title="Force send to Kitchen before location confirmed">🍳 Send to KOT</button>
                            `;
                        } else if (r.status === 'location_received') {
                            statusCol = `
                                <div>
                                    <span class="badge" style="background:rgba(16,185,129,0.15); color:#10b981; border:1px solid rgba(16,185,129,0.3); padding:4px 8px; border-radius:6px; font-weight:700; font-size:11px;">📍 Location Received!</span>
                                    ${r.google_maps_link ? `<div style="margin-top:4px;"><a href="${escapeHtml(r.google_maps_link)}" target="_blank" style="color:#38bdf8; font-size:12px; font-weight:700; text-decoration:underline;">🗺️ View on Google Maps</a></div>` : ''}
                                    ${r.customer_address ? `<div style="font-size:12px; color:var(--text-muted); margin-top:2px;">🏠 ${escapeHtml(r.customer_address)}</div>` : ''}
                                </div>
                            `;
                            actionCol = `
                                <button onclick="sendDeliveryRequestToKot(${r.id}, '${escapeHtml(r.token_number || r.order_id)}')" style="background:linear-gradient(135deg, #0284c7, #06b6d4); color:white; border:none; padding:9px 16px; border-radius:8px; font-size:13px; font-weight:800; cursor:pointer; box-shadow:0 4px 12px rgba(2,132,199,0.35); transition:all 0.2s;">
                                    🍳 Send to KOT
                                </button>
                            `;
                        } else if (r.status === 'preparing_in_kitchen') {
                            statusCol = `
                                <div>
                                    <span class="badge" style="background:rgba(2,132,199,0.15); color:#38bdf8; border:1px solid rgba(2,132,199,0.3); padding:4px 8px; border-radius:6px; font-weight:700; font-size:11px;">🍳 Cooking in Kitchen</span>
                                    ${r.google_maps_link ? `<div style="margin-top:4px;"><a href="${escapeHtml(r.google_maps_link)}" target="_blank" style="color:#38bdf8; font-size:12px; font-weight:600; text-decoration:underline;">🗺️ Map Link</a></div>` : ''}
                                    <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">KOT #${r.kot_id || '-'}</div>
                                </div>
                            `;
                            actionCol = `
                                <span style="font-size:12px; color:var(--text-muted); font-weight:600;">Awaiting Kitchen Ready...</span>
                            `;
                        }

                        html += `
                            <tr style="border-bottom: 1px solid var(--card-border); background: ${r.status === 'location_received' ? 'rgba(16, 185, 129, 0.05)' : 'transparent'};">
                                <td style="padding: 12px 10px; font-weight:800; font-size:15px; color:#38bdf8;">Token #${escapeHtml(r.token_number || r.order_id)}</td>
                                <td style="padding: 12px 10px; font-size: 12px; color: var(--text-muted);">${timeStr}</td>
                                <td style="padding: 12px 10px;">
                                    <div style="font-weight:700;">${escapeHtml(r.customer_name || 'Guest')}</div>
                                    <a href="tel:${escapeHtml(r.customer_mobile)}" style="color:#38bdf8; font-size:12px; text-decoration:none;">📱 ${escapeHtml(r.customer_mobile)}</a>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <div style="margin-bottom:4px;">${payBadge}</div>
                                    <div style="font-size:12px; color:var(--text-muted); max-width:220px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="${itemsSummary}">${itemsSummary}</div>
                                </td>
                                <td style="padding: 12px 10px;">${statusCol}</td>
                                <td style="padding: 12px 10px; text-align:right;">${actionCol}</td>
                            </tr>
                        `;
                    });

                    tbody.innerHTML = html;

                    $('#delivery-requests-table').DataTable({
                        destroy: true,
                        pageLength: 10,
                        order: [[1, "desc"]],
                        language: { search: "", searchPlaceholder: "Search requests..." }
                    });

                    if (isManual) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Refreshed', showConfirmButton: false, timer: 1000 });
                    }
                })
                .catch(err => console.error('Error fetching delivery requests:', err));
        }

        function sendDeliveryRequestToKot(deliveryId, tokenNumber) {
            Swal.fire({
                title: 'Send to Kitchen KOT?',
                text: `Dispatch Order #${tokenNumber} to the Kitchen? Once prepared and marked Ready by the kitchen, it will become available on the Delivery Drivers Terminal.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '🍳 Yes, Send to Kitchen',
                confirmButtonColor: '#0284c7',
                cancelButtonColor: '#64748b'
            }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('delivery_id', deliveryId);

                    fetch(basePath + '/delivery/send-request-kot', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Dispatched to Kitchen! 🍳',
                                text: `Order #${tokenNumber} sent to KOT. The chef will mark it ready.`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            fetchDeliveryRequests();
                            if (typeof fetchTakeawayDeliveryQueue === 'function') fetchTakeawayDeliveryQueue();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to dispatch to KOT.', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Network request failed.', 'error'));
                }
            });
        }

        function resendDeliveryWhatsApp(mobile, name, token, confirmToken, total, payType) {
            let cleanPhone = (mobile || '').replace(/[^0-9]/g, '');
            if (cleanPhone.length === 8) {
                cleanPhone = '973' + cleanPhone;
            }
            const protocol = window.location.protocol;
            const host = window.location.host;
            const rootPath = window.location.pathname.replace(/\/counter(\/.*)?$/, '');
            const confirmUrl = `${protocol}//${host}${rootPath}/delivery/confirm/${confirmToken}`;
            
            const msg = `Hello ${name || 'Customer'}! 👋
Thank you for ordering with us!

🛍️ *Order #${token}*
💰 *Total: ${total} ${currencyCode}*
💵 Payment: ${payType === 'cod' ? 'Cash on Delivery (COD)' : 'Already Paid'}

📍 *Please confirm your order and send your delivery location:*
${confirmUrl}

Thank you!`;
            const waUrl = `https://api.whatsapp.com/send?phone=${encodeURIComponent(cleanPhone)}&text=${encodeURIComponent(msg)}`;
            window.open(waUrl, '_blank');
        }

        function openManualAddressModal(deliveryId, currentAddress, currentMapsLink) {
            Swal.fire({
                title: '✏️ Enter Delivery Location',
                html: `
                    <div style="text-align:left; font-size:13px;">
                        <div style="margin-bottom:12px;">
                            <label style="font-weight:700; display:block; margin-bottom:4px;">Delivery Address</label>
                            <textarea id="manual-deliv-address" class="swal2-textarea" style="width:100%; height:60px; margin:0; box-sizing:border-box;" placeholder="Building, Road, Block, Area...">${escapeHtml(currentAddress || '')}</textarea>
                        </div>
                        <div style="margin-bottom:12px;">
                            <label style="font-weight:700; display:block; margin-bottom:4px;">Google Maps Link (Optional)</label>
                            <input type="text" id="manual-deliv-maps" class="swal2-input" style="width:100%; margin:0; box-sizing:border-box;" value="${escapeHtml(currentMapsLink || '')}" placeholder="https://maps.google.com/...">
                        </div>
                        <div>
                            <label style="font-weight:700; display:block; margin-bottom:4px;">Delivery Notes (Optional)</label>
                            <input type="text" id="manual-deliv-notes" class="swal2-input" style="width:100%; margin:0; box-sizing:border-box;" placeholder="e.g. Call before arrival">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Save Location',
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                preConfirm: () => {
                    return {
                        address: document.getElementById('manual-deliv-address').value.trim(),
                        maps: document.getElementById('manual-deliv-maps').value.trim(),
                        notes: document.getElementById('manual-deliv-notes').value.trim()
                    };
                }
            }).then(result => {
                if (result.isConfirmed && result.value) {
                    const formData = new FormData();
                    formData.append('delivery_id', deliveryId);
                    formData.append('customer_address', result.value.address);
                    formData.append('google_maps_link', result.value.maps);
                    formData.append('delivery_notes', result.value.notes);

                    fetch(basePath + '/delivery/manual-location', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Saved!', 'Delivery location updated.', 'success');
                            fetchDeliveryRequests();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to update location.', 'error');
                        }
                    });
                }
            });
        }

        function fetchTakeawayDeliveryQueue(isBackgroundPoll = false) {
            const startInput = document.getElementById('takeaway-live-start-date');
            const endInput = document.getElementById('takeaway-live-end-date');
            const startDate = startInput ? startInput.value : '';
            const endDate = endInput ? endInput.value : '';

            let url = `${basePath}/delivery-queue?_=${Date.now()}`;
            if (startDate && endDate) {
                url += `&start=${encodeURIComponent(startDate)}&end=${encodeURIComponent(endDate)}`;
            }

            fetch(url, { cache: 'no-store' })
                .then(res => res.json())
                .then(data => {
                    const orders = data.orders || [];
                    const nextJson = JSON.stringify(orders);

                    if (isBackgroundPoll && window.lastTakeawayDeliveryQueueJson && nextJson === window.lastTakeawayDeliveryQueueJson) {
                        return;
                    }

                    const searchInput = document.querySelector('#takeaway-ready-table_filter input');
                    if (isBackgroundPoll && searchInput && document.activeElement === searchInput) {
                        return;
                    }

                    window.lastTakeawayDeliveryQueueJson = nextJson;
                    lastTakeawayDeliveryQueueJson = nextJson;
                    renderTakeawayReadyTable(orders);
                })
                .catch(err => console.error('Error fetching delivery queue:', err));
        }

        function renderTakeawayReadyTable(orders) {
            let prevSearch = '';
            let prevPage = 0;
            if ($.fn.DataTable.isDataTable('#takeaway-ready-table')) {
                try {
                    const dt = $('#takeaway-ready-table').DataTable();
                    prevSearch = dt.search();
                    prevPage = dt.page();
                    dt.destroy();
                } catch(e) {}
            }

            const countEl = document.getElementById('takeaway-live-count');
            if (countEl) countEl.innerText = orders.length;

            const tbody = document.getElementById('takeaway-ready-body');
            if (!tbody) return;

            if (orders.length === 0) {
                tbody.innerHTML = '';
                takeawayReadyTable = $('#takeaway-ready-table').DataTable({
                    destroy: true,
                    dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                    pageLength: 15,
                    lengthMenu: [[15, 30, 50, -1], [15, 30, 50, "All"]],
                    lengthChange: true,
                    language: {
                        search: "",
                        searchPlaceholder: "Search takeaway orders...",
                        lengthMenu: "Show _MENU_ entries",
                        emptyTable: "No orders in takeaway queue."
                    },
                    columnDefs: [
                        { targets: 5, orderable: false, className: 'dt-right' }
                    ]
                });
                return;
            }

            let html = '';
            orders.forEach(o => {
                const isReady = parseInt(o.pending_items_count) === 0;
                const statusLabel = isReady ? 'Ready to Deliver' : 'Preparing in Kitchen';
                const statusColor = isReady ? 'var(--accent-green)' : 'var(--accent-orange)';
                const btnDisplay = 'inline-block';
                
                const tokenDisplay = o.order_type === 'online' 
                    ? `<div style="font-weight:800; font-size:16px; color:var(--accent-green);"><span style="font-size:12px;">🌐 ${escapeHtml(o.platform_name || 'Online')}</span><br>${escapeHtml(o.platform_order_number || o.token_number)}</div>`
                    : `<div style="font-weight:800; font-size:18px; color:${statusColor};">${escapeHtml(o.token_number || '-')}</div>`;

                const dateStr = o.created_at ? new Date(o.created_at.replace(' ', 'T')).toLocaleString([], { hour: '2-digit', minute: '2-digit', month: 'short', day: 'numeric' }) : '-';
                const rawSortTime = o.created_at || '';

                html += `
                    <tr style="border-bottom: 1px solid var(--card-border); background: ${isReady ? 'rgba(16, 185, 129, 0.05)' : 'rgba(255, 255, 255, 0.02)'};">
                        <td style="padding: 12px 10px;">${tokenDisplay}</td>
                        <td style="padding: 12px 10px; font-size: 13px; color: var(--text-muted);" data-order="${escapeHtml(rawSortTime)}">${escapeHtml(dateStr)}</td>
                        <td style="padding: 12px 10px; font-weight:600;">${escapeHtml(o.customer_name || 'Guest')}</td>
                        <td style="padding: 12px 10px;">${escapeHtml(o.customer_mobile || '-')}</td>
                        <td style="padding: 12px 10px; font-weight:700; color:${statusColor};">${statusLabel}</td>
                        <td style="padding: 12px 10px; text-align:right;">
                            ${getDeliveryActionHtml(o, o.id, o.bill_id || 0, o.customer_name, o.customer_mobile, o.bill_grand_total || 0)}
                            ${(!o.delivery_status || o.delivery_status !== 'delivered') ? `<button class="btn-pay" onclick="markTakeawayDelivered(${o.id})" style="display:${btnDisplay}; background:var(--accent-green); border:none; color:white; padding:8px 16px; border-radius:8px; font-weight:700; cursor:pointer;">Mark Delivered</button>` : ''}
                            ${!isReady ? '<span style="color:var(--text-muted); font-size:12px; margin-left:6px;">Waiting...</span>' : ''}
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;

            takeawayReadyTable = $('#takeaway-ready-table').DataTable({
                destroy: true,
                dom: '<"dt-header"fl>rt<"dt-footer"ip>',
                pageLength: 15,
                lengthMenu: [[15, 30, 50, -1], [15, 30, 50, "All"]],
                lengthChange: true,
                language: {
                    search: "",
                    searchPlaceholder: "Search takeaway orders...",
                    lengthMenu: "Show _MENU_ entries",
                    emptyTable: "No orders in takeaway queue."
                },
                order: [[1, "desc"]],
                columnDefs: [
                    { targets: 5, orderable: false, className: 'dt-right' }
                ]
            });

            if (prevSearch) {
                takeawayReadyTable.search(prevSearch).draw(false);
            }
            if (prevPage && prevPage < takeawayReadyTable.page.info().pages) {
                takeawayReadyTable.page(prevPage).draw(false);
            }
        }

        let completedTakeawayTable = null;

        function fetchCompletedTakeaways() {
            const startDate = document.getElementById('takeaway-start-date').value;
            const endDate = document.getElementById('takeaway-end-date').value;
            
            fetch(`${basePath}/completed-takeaways?start=${startDate}&end=${endDate}`)
                .then(res => res.json())
                .then(data => {
                    const orders = data.orders || [];
                    const summary = data.summary || { total_amount: 0, total_count: 0, qr_amount: 0, qr_count: 0, card_amount: 0, card_count: 0, cash_amount: 0, cash_count: 0, online_amount: 0, online_count: 0 };
                    
                    if (document.getElementById('takeaway-summary-container')) {
                        document.getElementById('takeaway-summary-container').innerHTML = `
                            <div><strong style="color:var(--text-muted);">Total Takeaway/Online:</strong> <span style="font-weight:700; color:var(--accent-green); font-size:15px;">${parseFloat(summary.total_amount).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span> <span style="color:var(--text-muted);">(${summary.total_count} trxn)</span></div>
                            <div style="border-left: 1px solid var(--card-border); padding-left: 15px;"><strong style="color:var(--text-muted);">💵 Cash:</strong> <span style="font-weight:600;">${parseFloat(summary.cash_amount).toFixed(window.PRICE_DECIMALS || 3)}</span> <span style="color:var(--text-muted); font-size:11px;">(${summary.cash_count})</span></div>
                            <div style="border-left: 1px solid var(--card-border); padding-left: 15px;"><strong style="color:var(--text-muted);">💳 Card:</strong> <span style="font-weight:600;">${parseFloat(summary.card_amount).toFixed(window.PRICE_DECIMALS || 3)}</span> <span style="color:var(--text-muted); font-size:11px;">(${summary.card_count})</span></div>
                            <div style="border-left: 1px solid var(--card-border); padding-left: 15px;"><strong style="color:var(--text-muted);">📱 QR:</strong> <span style="font-weight:600;">${parseFloat(summary.qr_amount).toFixed(window.PRICE_DECIMALS || 3)}</span> <span style="color:var(--text-muted); font-size:11px;">(${summary.qr_count})</span></div>
                            <div style="border-left: 1px solid var(--card-border); padding-left: 15px;"><strong style="color:var(--text-muted);">🌐 Online:</strong> <span style="font-weight:600; color:#f472b6;">${parseFloat(summary.online_amount || 0).toFixed(window.PRICE_DECIMALS || 3)}</span> <span style="color:var(--text-muted); font-size:11px;">(${summary.online_count || 0})</span></div>
                        `;
                    }
                    
                    if ($.fn.DataTable.isDataTable('#takeaway-completed-table')) {
                        $('#takeaway-completed-table').DataTable().destroy();
                    }
                    
                    const tbody = document.getElementById('takeaway-completed-body');
                    tbody.innerHTML = '';
                    
                    let html = '';
                    orders.forEach(o => {
                        const dateStr = new Date(o.updated_at || o.created_at).toLocaleString();
                        const tokenDisplay = o.order_type === 'online' 
                            ? `<span style="color:var(--accent-green);">🌐 ${escapeHtml(o.platform_name || 'Online')}<br>${escapeHtml(o.platform_order_number || o.token_number)}</span>`
                            : `${escapeHtml(o.token_number || '-')}`;
                        html += `
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <td style="padding: 12px 10px;">${dateStr}</td>
                                <td style="padding: 12px 10px; font-weight:600;">${tokenDisplay}</td>
                                <td style="padding: 12px 10px;">${escapeHtml(o.customer_name || 'Guest')}</td>
                                <td style="padding: 12px 10px;">${escapeHtml(o.customer_mobile || '-')}</td>
                                <td style="padding: 12px 10px; text-align:right; font-weight:700;" class="price-text">${parseFloat(o.grand_total || 0).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</td>
                                <td style="padding: 12px 10px; text-align:right;">
                                    <span style="text-transform:capitalize; margin-right:4px;">${o.payment_method === 'online' ? `🌐 Online (${escapeHtml(o.platform_name || 'Platform')})` : escapeHtml(o.payment_method || 'Cash')}</span>
                                    ${o.delivery_status ? getDeliveryActionHtml(o, o.id, o.bill_id || 0, o.customer_name, o.customer_mobile, o.grand_total || 0) : ''}
                                </td>
                            </tr>
                        `;
                    });
                    tbody.innerHTML = html;
                    
                    $('#takeaway-completed-table').DataTable({
                        "order": [[0, "desc"]],
                        "pageLength": 10,
                        "bDestroy": true,
                        "language": {
                            "emptyTable": "No completed takeaways in this date range."
                        }
                    });
                })
                .catch(err => console.error('Error fetching completed takeaways:', err));
        }

        function markTakeawayDelivered(orderId) {
            Swal.fire({
                title: 'Confirm Delivery',
                text: 'Has this order been handed to the customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Delivered',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/delivery-queue/deliver/' + orderId, { method: 'POST' })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Delivered!',
                                    text: 'Order marked as completed.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                                fetchTakeawayDeliveryQueue();
                                fetchCompletedTakeaways();
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: 'Failed to mark as delivered.',
                                    icon: 'error',
                                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                                });
                            }
                        })
                        .catch(err => console.error('Error marking delivered:', err));
                }
            });
        }

        function openCloseCounterModal() {
            fetch(basePath + '/session')
                .then(res => res.json())
                .then(data => {
                    const session = data.session;
                    if (!session) {
                        Swal.fire({
                            title: 'Error',
                            text: 'No active session found.',
                            icon: 'error',
                            background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                            color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                        });
                        return;
                    }
                    
                    const cur = currencyCode;
                    document.getElementById('sys-cash-total').innerText = parseFloat(session.cash_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-card-total').innerText = parseFloat(session.card_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-qr-total').innerText = parseFloat(session.qr_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-grand-total').innerText = parseFloat(session.system_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    
                    if (data.online_summary) {
                        const os = data.online_summary;
                        document.getElementById('sys-online-orders').innerText = os.order_count || 0;
                        document.getElementById('sys-online-discounts').innerText = '-' + parseFloat(os.discount_amount || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        const feesTotal = (parseFloat(os.service_fee || 0) + parseFloat(os.delivery_fee || 0));
                        document.getElementById('sys-online-fees').innerText = '+' + feesTotal.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        document.getElementById('sys-online-total').innerText = parseFloat(os.gross_total || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        document.getElementById('close-online-summary-box').style.display = 'block';
                    }
                    
                    // pre-populate inputs with system calculations so cashier can adjust them
                    document.getElementById('close-cash').value = parseFloat(session.cash_total).toFixed(window.PRICE_DECIMALS || 3);
                    document.getElementById('close-card').value = parseFloat(session.card_total).toFixed(window.PRICE_DECIMALS || 3);
                    document.getElementById('close-qr').value = parseFloat(session.qr_total).toFixed(window.PRICE_DECIMALS || 3);
                    document.getElementById('close-notes').value = '';

                    // set start and end time inputs
                    document.getElementById('close-start-time').value = formatSqlDatetime(session.opened_at);
                    document.getElementById('close-end-time').value = formatNowLocal();
                    
                    document.getElementById('close-counter-modal').style.display = 'flex';
                })
                .catch(err => console.error('Error fetching session info:', err));
        }

        function formatSqlDatetime(sqlDateStr) {
            if (!sqlDateStr) return '';
            return sqlDateStr.replace(' ', 'T').slice(0, 16);
        }

        function formatNowLocal() {
            const d = new Date();
            const pad = (n) => n.toString().padStart(2, '0');
            return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
        }

        function refreshCloseModalTotals() {
            const startTimeStr = document.getElementById('close-start-time').value;
            const endTimeStr = document.getElementById('close-end-time').value;
            
            const startTime = startTimeStr ? startTimeStr.replace('T', ' ') + ':00' : '';
            const endTime = endTimeStr ? endTimeStr.replace('T', ' ') + ':00' : '';

            const cur = currencyCode;
            fetch(basePath + '/session?start_time=' + encodeURIComponent(startTime) + '&end_time=' + encodeURIComponent(endTime))
                .then(res => res.json())
                .then(data => {
                    const session = data.session;
                    const totals = data.totals;
                    if (!session || !totals) return;
                    
                    document.getElementById('sys-cash-total').innerText = parseFloat(totals.cash_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-card-total').innerText = parseFloat(totals.card_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-qr-total').innerText = parseFloat(totals.qr_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    document.getElementById('sys-grand-total').innerText = parseFloat(totals.system_total).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                    
                    if (data.online_summary) {
                        const os = data.online_summary;
                        document.getElementById('sys-online-orders').innerText = os.order_count || 0;
                        document.getElementById('sys-online-discounts').innerText = '-' + parseFloat(os.discount_amount || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        const feesTotal = (parseFloat(os.service_fee || 0) + parseFloat(os.delivery_fee || 0));
                        document.getElementById('sys-online-fees').innerText = '+' + feesTotal.toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        document.getElementById('sys-online-total').innerText = parseFloat(os.gross_total || 0).toFixed(window.PRICE_DECIMALS || 3) + ' ' + cur;
                        document.getElementById('close-online-summary-box').style.display = 'block';
                    }
                    
                    document.getElementById('close-cash').value = parseFloat(totals.cash_total).toFixed(window.PRICE_DECIMALS || 3);
                    document.getElementById('close-card').value = parseFloat(totals.card_total).toFixed(window.PRICE_DECIMALS || 3);
                    document.getElementById('close-qr').value = parseFloat(totals.qr_total).toFixed(window.PRICE_DECIMALS || 3);
                })
                .catch(err => console.error('Error refreshing session totals:', err));
        }

        function submitCloseCounter() {
            const collectedCash = parseFloat(document.getElementById('close-cash').value) || 0;
            const collectedCard = parseFloat(document.getElementById('close-card').value) || 0;
            const collectedQr = parseFloat(document.getElementById('close-qr').value) || 0;
            const notes = document.getElementById('close-notes').value;

            const startTimeStr = document.getElementById('close-start-time').value;
            const endTimeStr = document.getElementById('close-end-time').value;
            const startTime = startTimeStr ? startTimeStr.replace('T', ' ') + ':00' : '';
            const endTime = endTimeStr ? endTimeStr.replace('T', ' ') + ':00' : '';

            Swal.fire({
                title: 'Submit Close Request?',
                text: 'Are you sure you want to request counter closure? You will be logged out and cannot perform further transactions until Admin confirms.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, submit request',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/session/close', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            collected_cash: collectedCash,
                            collected_card: collectedCard,
                            collected_qr: collectedQr,
                            notes: notes,
                            start_time: startTime,
                            end_time: endTime
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Submitted!',
                                text: 'Close request submitted. Redirecting to logout...',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            }).then(() => {
                                window.location.href = rootPath + '/logout';
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: data.error || 'Failed to submit close request.',
                                icon: 'error',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                        }
                    })
                    .catch(err => console.error('Error submitting close request:', err));
                }
            });
        }
        <?php endif; ?>
    </script>

    <!-- Footer -->
    <div class="page-footer" style="padding: 30px 20px; text-align: center; font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--card-border); margin-top: 40px;">
        Powered By <a href="javascript:void(0)" onclick="openSandsModal()" style="color: #818cf8; text-decoration: none; font-weight: 600;">SaNDS Lab</a>. All rights reserved to <?= htmlspecialchars($settings['restaurant_name']) ?>
    </div>

    <!-- SaNDS Lab Popup Modal -->
    <div id="sands-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 15, 25, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 2000; align-items: center; justify-content: center;">
        <div style="background: #ffffff; border: 1px solid rgba(0,0,0,0.08); padding: 35px 25px; border-radius: 24px; text-align: center; max-width: 340px; width: 90%; box-shadow: 0 20px 50px rgba(0,0,0,0.2); position: relative; color: #1f2937;">
            <button onclick="closeSandsModal()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: #6b7280; font-size: 24px; cursor: pointer; line-height: 1;">&times;</button>
            <div style="margin-bottom: 20px;">
                <img src="/logos/SaNDSLab-LogoNewUpdated.png" alt="SaNDS Lab Logo" style="max-width: 220px; height: auto; display: block; margin: 0 auto;">
            </div>
            <h3 style="font-size: 20px; font-weight: 800; color: #1f2937; margin-bottom: 5px;">SaNDS Lab</h3>
            <p style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 2px; text-transform: uppercase; letter-spacing: 0.5px;">Custom Software Developers</p>
            <p style="font-size: 11px; font-weight: 700; color: #7c3aed; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 1.5px;">AI Powered</p>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <a href="https://www.sandslab.com" target="_blank" style="display: block; background: linear-gradient(135deg, #6366f1, #a855f7); padding: 12px; border-radius: 12px; color: white; font-size: 14px; font-weight: 600; text-decoration: none; box-shadow: 0 4px 12px rgba(168,85,247,0.3);">🌐 Visit Website</a>
                <a href="https://wa.me/97335078079" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #25d366; padding: 12px; border-radius: 12px; color: white; font-size: 14px; font-weight: 600; text-decoration: none; box-shadow: 0 4px 12px rgba(37,211,102,0.3);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.503-5.739-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.864.002-2.637-1.03-5.118-2.91-6.999-1.88-1.882-4.36-2.914-7.001-2.915-5.442 0-9.867 4.42-9.871 9.866-.002 2.015.528 3.985 1.536 5.736l-.991 3.616 3.7-.977zm11.452-6.52c-.29-.145-1.716-.847-1.982-.944-.265-.098-.458-.146-.65.145-.193.292-.748.944-.917 1.138-.17.19-.338.213-.628.068-.29-.145-1.226-.452-2.336-1.443-.864-.77-1.447-1.722-1.616-2.012-.17-.29-.018-.447.127-.59.13-.13.29-.338.435-.508.145-.17.193-.29.29-.483.097-.19.048-.36-.024-.505-.072-.145-.65-1.568-.89-2.146-.233-.56-.47-.483-.65-.492-.168-.008-.362-.01-.555-.01-.193 0-.507.072-.77.36-.266.29-1.014.992-1.014 2.42 0 1.427 1.038 2.805 1.182 3 .145.195 2.043 3.12 4.95 4.377.69.298 1.23.477 1.65.61.693.22 1.325.19 1.822.115.555-.083 1.716-.7 1.96-1.375.242-.676.242-1.256.17-1.376-.073-.12-.266-.194-.556-.34z"/></svg>
                    Contact Now
                </a>
                <button onclick="openSandsProductsModal()" style="display: block; width: 100%; border: none; cursor: pointer; background: linear-gradient(135deg, #3b82f6, #06b6d4); padding: 12px; border-radius: 12px; color: white; font-size: 14px; font-weight: 600; box-shadow: 0 4px 12px rgba(59,130,246,0.3); text-align: center; margin-top: 12px;">🚀 Our Latest Products</button>
            </div>
        </div>
    </div>

    <!-- SaNDS Lab Products Modal -->
    <div id="sands-products-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(11, 15, 25, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); z-index: 2005; align-items: center; justify-content: center;">
        <div style="background: #ffffff; border: 1px solid rgba(0,0,0,0.08); padding: 30px 20px; border-radius: 24px; text-align: left; max-width: 600px; width: 95%; max-height: 80vh; display: flex; flex-direction: column; box-shadow: 0 20px 50px rgba(0,0,0,0.2); position: relative; color: #1f2937;">
            <button onclick="closeSandsProductsModal()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; color: #6b7280; font-size: 24px; cursor: pointer; line-height: 1; z-index: 10;">&times;</button>
            <h3 style="font-size: 20px; font-weight: 800; color: #1f2937; margin-bottom: 5px; text-align: center;">Our Latest Products</h3>
            <p style="font-size: 12px; color: #6b7280; text-align: center; margin-bottom: 20px;">Discover the innovative solutions by SaNDS Lab</p>
            
            <div id="sands-products-list" style="overflow-y: auto; padding-right: 5px; display: flex; flex-direction: column; gap: 15px; flex: 1;">
                <div style="text-align: center; color: #6b7280; padding: 20px;">Loading products...</div>
            </div>
        </div>
    </div>

    <script>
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

        function openSandsModal() { document.getElementById('sands-modal').style.display = 'flex'; }
        function closeSandsModal() { document.getElementById('sands-modal').style.display = 'none'; }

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

        function showWaiterLoginQr() {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/(admin|counter|kot)$/, '');
            const loginUrl = protocol + '//' + host + rootPath + '/login';
            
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
                            <button type="button" onclick="downloadQrDirectly('${loginUrl}', 'Waiter_Login_QR.png', '1000x1000')" style="background: var(--primary-grad); color: white; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(99,102,241,0.3); transition: transform 0.15s;">
                                <span>📥 Download High-Res QR (PNG)</span>
                            </button>
                            <button type="button" onclick="printQrPoster('${loginUrl}', '📱 Waiter Login', 'Scan with phone camera to log in to system')" style="background: rgba(255,255,255,0.08); border: 1px solid var(--card-border); color: var(--text-color); padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: transform 0.15s;">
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
                            <button type="button" onclick="downloadQrDirectly('${takeawayUrl}', 'TakeAway_Menu_QR.png', '1000x1000')" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(245,158,11,0.3); transition: transform 0.15s;">
                                <span>📥 Download High-Res QR (PNG)</span>
                            </button>
                            <button type="button" onclick="printQrPoster('${takeawayUrl}', '🛍️ Take Away Ordering', 'Scan with phone camera to order take away')" style="background: rgba(255,255,255,0.08); border: 1px solid var(--card-border); color: var(--text-color); padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: transform 0.15s;">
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
            let iframe = document.getElementById('download-qr-iframe');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'download-qr-iframe';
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

        function refreshEngagedTablesModalContent() {
            const listContainer = document.getElementById('modal-engaged-tables-list');
            if (!listContainer) return;

            // Group bills/orders by table_number
            const groups = {};
            const list = engagedTables || [];
            list.forEach(order => {
                const tbl = order.table_number;
                if (!groups[tbl]) {
                    groups[tbl] = [];
                }
                groups[tbl].push(order);
            });

            const tables = Object.keys(groups).sort((a, b) => parseInt(a) - parseInt(b));

            if (tables.length === 0) {
                listContainer.innerHTML = `
                    <div style="text-align: center; padding: 30px 10px; color: var(--text-muted); font-size: 14px;">
                        No engaged tables.
                    </div>
                `;
            } else {
                let engagedHtml = '';
                tables.forEach(tableNum => {
                    const tableOrders = groups[tableNum];
                    
                    if (tableOrders.length === 1) {
                        const order = tableOrders[0];
                        const grand = parseFloat(order.grand_total).toFixed(window.PRICE_DECIMALS || 3);
                        const badgeBg = order.order_status === 'active' ? 'rgba(99, 102, 241, 0.15)' : 'rgba(16, 185, 129, 0.15)';
                        const badgeColor = order.order_status === 'active' ? '#818cf8' : 'var(--accent-green)';
                        const badgeText = order.order_status === 'active' ? 'Ordering' : 'Billing';
                        
                        engagedHtml += `
                            <div onclick="selectEngagedTable(${order.order_id})" class="engaged-table-card">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 700; font-size: 14px; color: var(--text-color);">Table T${tableNum}</span>
                                    <span style="font-size: 10px; font-weight: 700; background: ${badgeBg}; color: ${badgeColor}; padding: 2px 6px; border-radius: 4px;">${badgeText}</span>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    <span>👤 ${order.waiter_name || 'Self-Order'}</span>
                                    <strong style="color: var(--accent-green);">${grand} ${currencyCode}</strong>
                                </div>
                            </div>
                        `;
                    } else {
                        let sumGrand = 0;
                        tableOrders.forEach(o => sumGrand += parseFloat(o.grand_total));
                        
                        let billsListHtml = '';
                        tableOrders.forEach(o => {
                            const grand = parseFloat(o.grand_total).toFixed(window.PRICE_DECIMALS || 3);
                            const label = o.bill_id ? `Receipt #${o.bill_id}` : `Active Order`;
                            billsListHtml += `
                                <div onclick="event.stopPropagation(); selectEngagedTable(${o.order_id})" class="engaged-table-subbill">
                                    <span>🧾 ${label} (${o.waiter_name || 'Self-Order'})</span>
                                    <strong style="color: var(--accent-green);">${grand} ${currencyCode}</strong>
                                </div>
                            `;
                        });

                        engagedHtml += `
                            <div class="engaged-table-card" style="background: rgba(99, 102, 241, 0.03); border: 1px solid rgba(99, 102, 241, 0.15); cursor: default;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 700; font-size: 14px; color: var(--text-color);">Table T${tableNum}</span>
                                    <span style="font-size: 10px; font-weight: 700; background: rgba(99, 102, 241, 0.15); color: #818cf8; padding: 2px 6px; border-radius: 4px;">${tableOrders.length} Sessions</span>
                                </div>
                                <div style="font-size: 12px; color: var(--text-muted); display: flex; justify-content: space-between; border-bottom: 1px dashed rgba(255,255,255,0.05); padding-bottom: 4px; margin-bottom: 4px; margin-top: 2px;">
                                    <span>Total Engaged:</span>
                                    <strong style="color: var(--accent-green);">${sumGrand.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong>
                                </div>
                                ${billsListHtml}
                            </div>
                        `;
                    }
                });
                listContainer.innerHTML = engagedHtml;
            }
        }

        function showEngagedTablesModal() {
            refreshEngagedTablesModalContent();
            document.getElementById('engaged-tables-modal').style.display = 'flex';
        }

        function closeEngagedTablesModal() {
            document.getElementById('engaged-tables-modal').style.display = 'none';
        }

        function selectEngagedTable(orderId) {
            closeEngagedTablesModal();
            openOrderItemsModal(orderId);
        }
        function confirmOnlineOrderToKOT(orderId) {
            Swal.fire({
                title: 'Confirm to KOT?',
                text: "This will send the online order to the kitchen. It will not enter the billing queue.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Send to KOT',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/order/online/confirm/' + orderId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Order sent to KOT.',
                                icon: 'success',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                            closeBillItemsModal();
                            if (typeof fetchActiveOnlineOrders === 'function') fetchActiveOnlineOrders();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to confirm order.', 'error');
                        }
                    });
                }
            });
        }

        function cancelOnlineOrder(orderId) {
            Swal.fire({
                title: 'Cancel Order?',
                text: "Are you sure you want to cancel this online order? There are no items added.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Cancel',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/order/cancel/' + orderId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Cancelled!',
                                text: 'Order has been cancelled.',
                                icon: 'success',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                            closeBillItemsModal();
                            if (typeof fetchActiveOnlineOrders === 'function') fetchActiveOnlineOrders();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to cancel order.', 'error');
                        }
                    });
                }
            });
        }

        function closeTableAndGenerateBill(orderId) {
            Swal.fire({
                title: 'Close Table?',
                text: "Are you sure you want to close this table and generate the bill? Active ordering session will end.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f97316',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Close Table',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(basePath + '/order/close/' + orderId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Success',
                                text: 'Table closed and bill generated successfully.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false,
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                            
                            // Re-fetch all data
                            fetchBills();
                            fetchEngagedTables();
                            
                            // Close the details modal
                            closeBillItemsModal();
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Failed to close table.',
                                icon: 'error',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Error closing table:', err);
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred.',
                            icon: 'error',
                            background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                            color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                        });
                    });
                }
            });
        }

        function releaseTable(orderId) {
            Swal.fire({
                title: 'Release Table?',
                text: "Are you sure you want to release this table and make it available? This will delete the empty session.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Release Table',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(rootPath + '/api/orders/cancel/' + orderId, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Success',
                                text: 'Table released successfully.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                            
                            // Re-fetch all data
                            fetchBills();
                            fetchEngagedTables();
                            
                            // Close the details modal
                            closeBillItemsModal();
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Failed to release table.',
                                icon: 'error',
                                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                            });
                        }
                    })
                    .catch(err => {
                        console.error('Error releasing table:', err);
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred.',
                            icon: 'error',
                            background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                            color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                        });
                    });
                }
            });
        }
        let currentRefundedList = {};
        
        function fetchRefundedItemsList() {
            const startDate = document.getElementById('refunded-start-date') ? document.getElementById('refunded-start-date').value : '';
            const endDate = document.getElementById('refunded-end-date') ? document.getElementById('refunded-end-date').value : '';
            const queryParams = startDate && endDate ? `?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}` : '';
            
            fetch(rootPath + '/counter/refunds/completed' + queryParams)
                .then(res => res.json())
                .then(data => {
                    if (data.summary) {
                        const summary = data.summary;
                        document.getElementById('refunded-summary-container').innerHTML = `
                            <div><strong style="color:var(--text-muted);">Total Refunds:</strong> <span style="font-weight:700; color:#ef4444; font-size:15px;">${parseFloat(summary.total_refund_amount).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span> <span style="color:var(--text-muted);">(${summary.total_count} trxn)</span></div>
                        `;
                    }
                    if (data.refunds) {
                        const tbody = document.getElementById('takeaway-refunded-list-body');
                        
                        if (data.refunds.length > 0) {
                            if ($.fn.DataTable.isDataTable('#takeaway-refunded-list-table')) {
                                $('#takeaway-refunded-list-table').DataTable().destroy();
                            }
                            
                            tbody.innerHTML = '';
                            currentRefundedList = {};
                            data.refunds.forEach(r => {
                                currentRefundedList[r.order_id] = r;
                                const tr = document.createElement('tr');
                                tr.style.borderBottom = '1px solid var(--card-border)';
                                tr.innerHTML = `
                                    <td style="padding: 12px 10px; font-weight: 600;">${r.token_number}</td>
                                    <td style="padding: 12px 10px; color: var(--text-muted);">${r.customer_name || 'Walk-in'}</td>
                                    <td style="padding: 12px 10px; font-weight: 500;">${r.customer_mobile || '-'}</td>
                                    <td style="padding: 12px 10px; font-weight: 600; color: #10b981;">${r.total_refund_amount} BHD</td>
                                    <td style="padding: 12px 10px; text-align: right;">
                                        <button onclick="viewRefundedListDetails(${r.order_id})" class="btn-action btn-print" style="margin: 0;">View Details</button>
                                    </td>
                                `;
                                tbody.appendChild(tr);
                            });
                            
                            $('#takeaway-refunded-list-table').DataTable({
                                "paging": true,
                                "searching": true,
                                "ordering": true,
                                "info": true,
                                "pageLength": 20,
                                "bDestroy": true,
                                "language": {
                                    "emptyTable": "No completely refunded items found."
                                }
                            });
                        } else {
                            if ($.fn.DataTable.isDataTable('#takeaway-refunded-list-table')) {
                                $('#takeaway-refunded-list-table').DataTable().destroy();
                            }
                            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-muted);">No completely refunded items found.</td></tr>';
                        }
                    }
                })
                .catch(err => console.error('Error fetching refunded list:', err));
        }
        
        function viewRefundedListDetails(orderId) {
            const order = currentRefundedList[orderId];
            if (!order) return;
            
            document.getElementById('refund-token-display').innerText = order.token_number;
            document.getElementById('refund-total-display').innerText = order.total_refund_amount + ' ' + currencyCode;
            
            let html = `
                <div style="margin-bottom: 20px; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 12px; border: 1px solid var(--card-border);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span style="color: var(--text-muted);">Customer:</span>
                        <span style="font-weight: bold;">${order.customer_name || 'Walk-in'}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                        <span style="color: var(--text-muted);">Mobile:</span>
                        <span style="font-weight: bold;">${order.customer_mobile || '-'}</span>
                    </div>
                </div>
                
                <h4 style="text-align: left; margin-bottom: 15px; color: var(--text-muted);">Refunded Items</h4>
                <div style="overflow-x: auto; background: var(--bg-dark); border-radius: 12px; border: 1px solid var(--card-border);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--card-border); background: rgba(0,0,0,0.2);">
                                <th style="text-align: left; padding: 12px; color: var(--text-muted); font-weight: 500;">Item</th>
                                <th style="text-align: center; padding: 12px; color: var(--text-muted); font-weight: 500;">Qty</th>
                                <th style="text-align: right; padding: 12px; color: var(--text-muted); font-weight: 500;">Refund Amount</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            order.items.forEach(item => {
                html += `
                    <tr style="border-bottom: 1px solid var(--card-border);">
                        <td style="padding: 12px; text-align: left; font-weight: 600;">
                            ${item.product_name}
                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">KOT: ${item.kot_number}</div>
                        </td>
                        <td style="padding: 12px; text-align: center; font-weight: 600;">${item.quantity}</td>
                        <td style="padding: 12px; text-align: right; font-weight: bold; color: #10b981;">${item.refund_amount} BHD</td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            // Re-using the same modal but hiding the process buttons since it's already refunded
            document.getElementById('refund-items-container').innerHTML = html;
            
            // Hide the Process Order Refund button
            const btn = document.getElementById('process-order-refund-btn');
            if (btn) btn.style.display = 'none';
            
            document.getElementById('order-refund-modal').style.display = 'flex';
        }

        function showOnlineOrderModal() {
            document.getElementById('online-order-modal').style.display = 'flex';
        }

        function closeOnlineOrderModal() {
            document.getElementById('online-order-modal').style.display = 'none';
        }

        function createOnlineOrder() {
            const platformId = document.getElementById('oo-platform').value;
            const orderNumber = document.getElementById('oo-number').value.trim();
            const custName = document.getElementById('oo-cust-name').value.trim();
            const custMobile = document.getElementById('oo-cust-mobile').value.trim();

            if (!platformId || !orderNumber) {
                Swal.fire('Error', 'Platform and Order Number are required.', 'error');
                return;
            }

            fetch(`${basePath}/order/online/create`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    platform_id: platformId,
                    platform_order_number: orderNumber,
                    customer_name: custName,
                    customer_mobile: custMobile
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Order Created!',
                        text: 'You can now add items to this order.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        closeOnlineOrderModal();
                        document.getElementById('oo-number').value = '';
                        document.getElementById('oo-cust-name').value = '';
                        document.getElementById('oo-cust-mobile').value = '';
                        // Open the add items modal for this order ID
                        openOrderItemsModal(data.order_id);
                        fetchTakeawayDeliveryQueue();
                        fetchEngagedTables();
                    });
                } else {
                    Swal.fire('Error', data.error || 'Failed to create online order.', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Network error. Please try again.', 'error');
            });
        }

        let currentCounterTransData = [];
        let currentCounterTransCat = 'all';
        let counterTransactionsTable = null;

        function filterCounterTransactionsTab(cat) {
            document.querySelectorAll('.counter-trans-tab-btn').forEach(b => b.classList.remove('active'));
            const activeBtn = document.querySelector(`.counter-trans-tab-btn[data-cat="${cat}"]`);
            if (activeBtn) activeBtn.classList.add('active');
            currentCounterTransCat = cat;
            renderCounterTransactionsTable();
        }

        function renderCounterTransactionsTable() {
            if ($.fn.DataTable.isDataTable('#counter-transactions-table')) {
                $('#counter-transactions-table').DataTable().destroy();
            }

            const tbody = document.getElementById('counter-transactions-table-body');
            tbody.innerHTML = '';

            // Update cancelled count badge
            const cancelledCount = currentCounterTransData.filter(t => t.is_cancelled || (t.status || '').toLowerCase() === 'cancelled').length;
            const badgeEl = document.getElementById('counter-cancelled-badge');
            if (badgeEl) badgeEl.innerText = cancelledCount;

            let filteredData = [];
            if (currentCounterTransCat === 'cancelled') {
                filteredData = currentCounterTransData.filter(t => t.is_cancelled || (t.status || '').toLowerCase() === 'cancelled');
            } else if (currentCounterTransCat === 'all') {
                filteredData = currentCounterTransData.filter(t => !t.is_cancelled && (t.status || '').toLowerCase() !== 'cancelled');
            } else {
                filteredData = currentCounterTransData.filter(t => (!t.is_cancelled && (t.status || '').toLowerCase() !== 'cancelled') && t.category === currentCounterTransCat);
            }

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

                let detailsHtml = escapeHtml(row.details || '');
                if (isCancelled) {
                    const by = row.cancelled_by ? `Cancelled By: <strong>${escapeHtml(row.cancelled_by)}</strong>` : 'Cancelled By: Admin';
                    const reason = row.cancellation_reason ? `<div style="font-size:11.5px; color:#ef4444; margin-top:2px;">📝 Reason: <em>${escapeHtml(row.cancellation_reason)}</em></div>` : '';
                    const at = row.cancelled_at ? `<div style="font-size:10.5px; color:var(--text-muted); margin-top:1px;">🕒 ${row.cancelled_at}</div>` : '';
                    detailsHtml += `<div style="margin-top: 5px; padding: 4px 8px; background: rgba(239,68,68,0.08); border-radius: 6px; border: 1px dashed rgba(239,68,68,0.25); font-size: 11.5px;">${by}${reason}${at}</div>`;
                }

                let amountDisplay = `${parseFloat(row.total).toFixed(window.PRICE_DECIMALS || 3)} <small style="font-size: 0.7em; color: var(--text-muted);">${currencyCode}</small>`;
                if (isCancelled) {
                    const orig = parseFloat(row.original_total || 0);
                    amountDisplay = `<div style="text-align: right;"><span style="color:#ef4444; text-decoration:line-through; font-size:11px; margin-right:4px;">${orig.toFixed(window.PRICE_DECIMALS || 3)}</span><span style="font-weight:700; color:var(--text-muted);">0.000</span> <small style="font-size: 0.7em; color: var(--text-muted);">${currencyCode}</small></div>`;
                }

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
                    payMethodDisplay = `${icon} ${escapeHtml(row.payment_method)}`;
                }

                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid var(--card-border)';
                tr.innerHTML = `
                    <td style="padding: 12px 10px; font-weight:600;">#${row.order_id}</td>
                    <td style="padding: 12px 10px;">${row.created_at}</td>
                    <td style="padding: 12px 10px;"><span class="badge ${badgeClass}">${(row.order_type||'').replace('_', ' ').toUpperCase()}</span></td>
                    <td style="padding: 12px 10px;">${detailsHtml}</td>
                    <td style="padding: 12px 10px;"><span class="badge ${statusBadge}">${isCancelled ? 'CANCELLED' : (row.status || 'Unknown')}</span></td>
                    <td style="padding: 12px 10px;">${payMethodDisplay}</td>
                    <td class="price-text" style="font-weight:700; text-align:right; padding: 12px 10px;">${amountDisplay}</td>
                    <td style="text-align: center; padding: 12px 10px;">
                        <div style="display: inline-flex; align-items: center; gap: 6px; justify-content: center; flex-wrap: wrap;">
                            <button type="button" class="btn-action btn-print" onclick="viewCounterOrderDetails(${row.order_id})" style="padding: 6px 12px; font-size: 12px; margin: 0; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                <span>📋</span> Order Details
                            </button>
                            ${(!isCancelled && canCancel) ? `
                                <button type="button" class="btn-action" onclick="cancelCounterTransaction(${row.order_id})" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); border-radius: 6px; padding: 6px 10px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" title="Cancel Transaction">
                                    <span>🚫</span> Cancel
                                </button>
                            ` : ''}
                            ${isSuperAdmin ? `
                                <button type="button" class="btn-action" onclick="deleteCounterTransaction(${row.order_id})" style="background: #ef4444; color: white; border: none; border-radius: 6px; padding: 6px 10px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25);" title="Superadmin Only: Delete Transaction">
                                    <span>🗑️</span> Delete
                                </button>
                            ` : ''}
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            counterTransactionsTable = $('#counter-transactions-table').DataTable({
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

            document.getElementById('counter-trans-total-amount').innerText = totalSum.toFixed(window.PRICE_DECIMALS || 3);
            document.getElementById('counter-trans-total-count').innerText = filteredData.length;
        }

        let lastCounterTransJson = '';

        function resetCounterTransToShift() {
            const win = computeCounterShiftWindow('current');
            document.getElementById('counter-trans-start-date').value = win.fromDateStr;
            document.getElementById('counter-trans-start-time').value = win.fromTimeStr;
            document.getElementById('counter-trans-end-date').value = win.toDateStr;
            document.getElementById('counter-trans-end-time').value = win.toTimeStr;
            loadCounterTransactionsReport(false);
        }

        function loadCounterTransactionsReport(isBackgroundPoll = false) {
            let startDate = document.getElementById('counter-trans-start-date').value;
            let endDate = document.getElementById('counter-trans-end-date').value;
            const startTimeEl = document.getElementById('counter-trans-start-time');
            const endTimeEl = document.getElementById('counter-trans-end-time');
            const startTime = startTimeEl && startTimeEl.value ? startTimeEl.value + ':00' : '00:00:00';
            const endTime = endTimeEl && endTimeEl.value ? endTimeEl.value + ':59' : '23:59:59';

            if (!startDate) {
                resetCounterTransToShift();
                return;
            }
            if (!endDate) endDate = startDate;

            fetch(`${rootPath}/counter/reports/transactions?startDate=${encodeURIComponent(startDate)}&startTime=${encodeURIComponent(startTime)}&endDate=${encodeURIComponent(endDate)}&endTime=${encodeURIComponent(endTime)}&_=${Date.now()}`, {
                cache: 'no-store'
            })
                .then(res => res.json())
                .then(res => {
                    if(res.status === 'success') {
                        const nextData = res.data || [];
                        const nextJson = JSON.stringify(nextData);
                        if (isBackgroundPoll && nextJson === lastCounterTransJson) {
                            return;
                        }
                        lastCounterTransJson = nextJson;
                        currentCounterTransData = nextData;
                        renderCounterTransactionsTable();
                    }
                })
                .catch(err => console.error('Error loading counter transactions:', err));
        }

        let currentCounterViewOrderId = null;

        function viewCounterOrderDetails(orderId) {
            currentCounterViewOrderId = orderId;

            fetch(`${rootPath}/counter/order/${orderId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error || !data.order) {
                        Swal.fire({ title: 'Error', text: data.error || 'Failed to load order details', icon: 'error' });
                        return;
                    }
                    const o = data.order;
                    const settings = data.settings || {};

                    document.getElementById('counter-modal-order-title').innerText = `📋 Order Details #${o.id}`;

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

                    document.getElementById('counter-modal-order-badges').innerHTML = `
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

                    document.getElementById('counter-modal-order-meta').innerHTML = `
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">TYPE / LOCATION</span> <strong>${detailDisplay}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">CUSTOMER</span> <strong>${escapeHtml(o.customer_name || 'Guest')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">MOBILE</span> <strong>${escapeHtml(o.customer_mobile || '-')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">WAITER / SERVER</span> <strong>${escapeHtml(o.waiter_name || 'Self-Order')}</strong></div>
                        <div><span style="color:var(--text-muted); display:block; font-size:11px;">DATE & TIME</span> <strong>${dateStr}</strong></div>
                    `;

                    const tbody = document.getElementById('counter-modal-items-body');
                    tbody.innerHTML = '';
                    if (o.items && o.items.length > 0) {
                        o.items.forEach(item => {
                            const price = parseFloat(item.price || 0);
                            const qty = parseInt(item.total_quantity || item.quantity || 1);
                            const sub = parseFloat(item.subtotal_price || (price * qty));
                            const notes = item.notes ? `<div style="font-size:11px; color:var(--accent-orange); margin-top:2px;">📝 ${escapeHtml(item.notes)}</div>` : '';
                            tbody.innerHTML += `
                                <tr style="border-bottom: 1px solid var(--card-border);">
                                    <td style="padding: 10px 12px; font-weight: 600;">${escapeHtml(item.product_name || item.name)}${notes}</td>
                                    <td style="padding: 10px 12px; text-align: right;" class="price-text">${price.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</td>
                                    <td style="padding: 10px 12px; text-align: center; font-weight: 700;">${qty}</td>
                                    <td style="padding: 10px 12px; text-align: right; font-weight: 600;" class="price-text">${sub.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</td>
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

                    document.getElementById('counter-modal-totals-box').innerHTML = `
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">Subtotal:</span>
                            <span class="price-text" style="font-weight:600;">${subtotal.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">${taxLabel}:</span>
                            <span class="price-text" style="color:var(--accent-orange); font-weight:600;">+${taxAmount.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span>
                        </div>
                        ${discountAmount > 0 ? `
                        <div style="display:flex; justify-content:space-between; margin-bottom: 4px;">
                            <span style="color:var(--text-muted);">Discount:</span>
                            <span class="price-text" style="color:var(--accent-red); font-weight:600;">-${discountAmount.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span>
                        </div>` : ''}
                        <div style="display:flex; justify-content:space-between; border-top: 1px dashed var(--card-border); padding-top: 8px; margin-top: 6px; font-size: 16px; font-weight: 800;">
                            <span>Grand Total:</span>
                            <span class="price-text" style="color:var(--accent-green);">${grandTotal.toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</span>
                        </div>
                    `;

                    const cancelBtn = document.getElementById('counter-modal-cancel-btn');
                    if (cancelBtn) {
                        if ((o.status || '').toLowerCase() === 'cancelled') {
                            cancelBtn.style.display = 'none';
                        } else {
                            cancelBtn.style.display = 'inline-flex';
                        }
                    }

                    document.getElementById('counter-modal-print-btn').onclick = function() {
                        printOrderReceipt(o.id);
                    };

                    document.getElementById('counter-order-details-modal').style.display = 'flex';
                })
                .catch(err => {
                    console.error('Error fetching order details:', err);
                    Swal.fire({ title: 'Error', text: 'An unexpected error occurred while loading order details.', icon: 'error' });
                });
        }

        function cancelCurrentCounterModalTransaction() {
            if (currentCounterViewOrderId) {
                cancelCounterTransaction(currentCounterViewOrderId, true);
            }
        }

        function cancelCounterTransaction(orderId, fromModal = false) {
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
                inputPlaceholder: 'Enter cancellation note / reason (e.g., Customer cancelled, Wrong items entered, etc.)...',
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
                    return fetch(rootPath + '/counter/transactions/cancel/' + orderId, {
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
                                <p style="margin: 0; color: var(--text-muted); font-size: 12.5px;">Cancelled by: <strong>${escapeHtml(result.value.cancelled_by || 'Admin')}</strong></p>
                            </div>
                        `,
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    if (fromModal) {
                        closeCounterOrderDetailsModal();
                    }
                    if (typeof loadCounterTransactionsReport === 'function') {
                        loadCounterTransactionsReport();
                    }
                    if (typeof fetchBills === 'function') {
                        fetchBills();
                    }
                }
            });
        }

        function deleteCurrentCounterModalTransaction() {
            if (currentCounterViewOrderId) {
                deleteCounterTransaction(currentCounterViewOrderId, true);
            }
        }

        function deleteCounterTransaction(orderId, fromModal = false) {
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
                        <p style="margin-bottom: 8px; color: #ef4444; font-weight: 700;">⚠️ This action will permanently remove this transaction!</p>
                        <ul style="margin: 0 0 12px 20px; color: var(--text-muted); font-size: 13px;">
                            <li>The Bill and Order will be erased from the database.</li>
                            <li>Associated KOT kitchen tickets will be removed.</li>
                            <li>Cashier shift total will be automatically updated.</li>
                            <li>Sales reports and VAT/Tax reports will be recalculated.</li>
                            <li>Inventory ingredients will be restored back to stock.</li>
                        </ul>
                        <p style="margin: 0; font-size: 12.5px; color: var(--text-muted);">Confirm deletion of Transaction #${orderId}?</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#4b5563',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(rootPath + '/counter/transactions/delete/' + orderId, {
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
                    if (Array.isArray(currentCounterTransData)) {
                        currentCounterTransData = currentCounterTransData.filter(t => t.order_id != orderId);
                        renderCounterTransactionsTable();
                    }

                    Swal.fire({
                        title: 'Deleted Successfully!',
                        text: result.value.message || 'Transaction removed and shift updated.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                    if (fromModal) {
                        closeCounterOrderDetailsModal();
                    }
                    if (typeof loadCounterTransactionsReport === 'function') {
                        loadCounterTransactionsReport();
                    }
                    if (typeof fetchBills === 'function') {
                        fetchBills();
                    }
                }
            });
        }

        function closeCounterOrderDetailsModal() {
            document.getElementById('counter-order-details-modal').style.display = 'none';
        }

        // ==========================================
        // COUNTER TOTAL COLLECTION REPORT
        // ==========================================
        let counterCurrentCollectionData = null;

        function setCounterShiftPreset(preset) {
            const win = computeCounterShiftWindow(preset);

            const fromDateEl = document.getElementById('counter-tc-from-date');
            const toDateEl = document.getElementById('counter-tc-to-date');
            const fromTimeEl = document.getElementById('counter-tc-from-time');
            const toTimeEl = document.getElementById('counter-tc-to-time');

            if (fromDateEl) fromDateEl.value = win.fromDateStr;
            if (toDateEl) toDateEl.value = win.toDateStr;
            if (fromTimeEl) fromTimeEl.value = win.fromTimeStr;
            if (toTimeEl) toTimeEl.value = win.toTimeStr;

            applyShiftPresetStyles('.btn-shift-preset-counter', 'btn-preset-counter-' + preset.replace('_', '-'));

            loadCounterTotalCollectionReport();
        }

        function loadCounterTotalCollectionReport() {
            const fromDateEl = document.getElementById('counter-tc-from-date');
            const toDateEl = document.getElementById('counter-tc-to-date');
            const fromTimeEl = document.getElementById('counter-tc-from-time');
            const toTimeEl = document.getElementById('counter-tc-to-time');

            if (!fromDateEl || !toDateEl) return;

            if (!fromDateEl.value || !toDateEl.value) {
                setCounterShiftPreset('current');
                return;
            }

            const fromDateTime = fromDateEl.value + ' ' + (fromTimeEl.value ? fromTimeEl.value + ':00' : '00:00:00');
            const toDateTime = toDateEl.value + ' ' + (toTimeEl.value ? toTimeEl.value + ':59' : '23:59:59');

            const container = document.getElementById('counter-tc-categories-container');
            if (container) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <div style="font-size: 22px; margin-bottom: 8px;">⏳</div>
                        <div>Loading shift collection data...</div>
                    </div>`;
            }

            const badge = document.getElementById('counter-tc-period-badge');
            if (badge) {
                badge.textContent = `📅 ${fromDateTime} ➔ ${toDateTime}`;
            }

            const url = `${rootPath}/counter/reports/total-collection?startDateTime=${encodeURIComponent(fromDateTime)}&endDateTime=${encodeURIComponent(toDateTime)}&_=${Date.now()}`;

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
                        counterCurrentCollectionData = res.data;
                        renderCounterTotalCollectionReport(res.data);
                    } else {
                        if (container) {
                            container.innerHTML = `<div style="text-align: center; padding: 30px; color: var(--accent-red);">Failed to load collection data: ${res.message || 'Unknown error'}</div>`;
                        }
                    }
                })
                .catch(err => {
                    console.error('Counter Total Collection fetch error:', err);
                    if (container) {
                        container.innerHTML = `<div style="text-align: center; padding: 30px; color: var(--accent-red);">Error loading collection data: ${escapeHtml(err.message || 'Please try again')}.</div>`;
                    }
                });
        }

        function renderCounterTotalCollectionReport(data) {
            const dec = window.PRICE_DECIMALS || 3;
            const sum = data.summary || {};
            const cats = data.categories || {};

            // Update KPI Cards
            document.getElementById('counter-tc-cash-total').textContent = (sum.cash_total || 0).toFixed(dec);
            const counterCashDeduction = parseFloat(sum.cash_to_petty_cash || 0);
            document.getElementById('counter-tc-cash-count').textContent = counterCashDeduction > 0
                ? `${cats.cash ? cats.cash.count : 0} txns (Gross: ${(sum.cash_gross_total || 0).toFixed(dec)} − Petty Cash: ${counterCashDeduction.toFixed(dec)})`
                : `${cats.cash ? cats.cash.count : 0} transactions`;

            document.getElementById('counter-tc-card-total').textContent = (sum.card_total || 0).toFixed(dec);
            document.getElementById('counter-tc-card-count').textContent = `${cats.card ? cats.card.count : 0} transactions`;

            document.getElementById('counter-tc-qr-total').textContent = (sum.qr_total || 0).toFixed(dec);
            document.getElementById('counter-tc-qr-count').textContent = `${cats.qr ? cats.qr.count : 0} transactions`;

            document.getElementById('counter-tc-online-total').textContent = (sum.online_total || 0).toFixed(dec);
            let onlineOrderCount = 0;
            if (Array.isArray(cats.online_providers)) {
                onlineOrderCount = cats.online_providers.reduce((acc, p) => acc + (p.count || 0), 0);
            }
            document.getElementById('counter-tc-online-count').textContent = `${onlineOrderCount} orders (${(cats.online_providers || []).map(p => p.name).join(', ') || 'None'})`;

            document.getElementById('counter-tc-grand-total').textContent = (sum.grand_total || 0).toFixed(dec);
            document.getElementById('counter-tc-total-bills').textContent = `${sum.total_bills || 0} Total Paid Orders`;

            const container = document.getElementById('counter-tc-categories-container');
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

            function buildStandardCard(catKey, catObj, icon, title, colorHex, borderHex) {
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
                                    <a href="javascript:void(0)" onclick="viewCounterOrderDetails(${it.order_id})" style="color: ${colorHex}; text-decoration: none;">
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
                                    <div style="font-size: 20px; font-weight: 900; color: ${colorHex};">${total} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${currencyCode}</span></div>
                                </div>
                                <button type="button" onclick="toggleCounterTotalCollectionCard('${catKey}')" id="btn-toggle-counter-${catKey}" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                    ▼ Toggle Child Table
                                </button>
                            </div>
                        </div>

                        ${catKey === 'cash' && parseFloat(catObj?.petty_cash_deduction || 0) > 0 ? `
                        <div style="background: rgba(245,158,11,0.08); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                            <div><strong style="color:var(--text-color);">Gross Cash Sales:</strong> ${parseFloat(catObj.gross_total || 0).toFixed(dec)} ${currencyCode}</div>
                            <div><strong style="color:#f59e0b;">Less Transferred to Petty Cash (-):</strong> -${parseFloat(catObj.petty_cash_deduction || 0).toFixed(dec)} ${currencyCode}</div>
                            <div><strong style="color:#10b981;">Net Cash in Drawer (=):</strong> ${total} ${currencyCode}</div>
                        </div>` : ''}
                        <div id="content-counter-${catKey}" style="overflow-x: auto; display: block;">
                            <table class="data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                <thead>
                                    <tr style="background: rgba(255,255,255,0.01); border-bottom: 1px solid var(--card-border);">
                                        <th style="padding: 10px 12px; width: 40px; text-align: left;">#</th>
                                        <th style="padding: 10px 12px; text-align: left;">Bill #</th>
                                        <th style="padding: 10px 12px; text-align: left;">Order / Ref</th>
                                        <th style="padding: 10px 12px; text-align: left;">Type</th>
                                        <th style="padding: 10px 12px; text-align: left;">Date & Time</th>
                                        <th style="padding: 10px 12px; text-align: left;">Cashier</th>
                                        <th style="padding: 10px 12px; text-align: right;">Amount (${currencyCode})</th>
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
                                            ${total} ${currencyCode}
                                        </td>
                                        <td style="padding: 12px; color: var(--text-muted); font-size: 12px;">${count} items</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                `;
            }

            if (cats.cash) {
                html += buildStandardCard('cash', cats.cash, '💵', 'Cash Drawer Collection', '#10b981', 'rgba(16,185,129,0.25)');
            }
            if (cats.card) {
                html += buildStandardCard('card', cats.card, '💳', 'Card Machine Collection', '#3b82f6', 'rgba(59,130,246,0.25)');
            }
            if (cats.qr) {
                html += buildStandardCard('qr', cats.qr, '📱', 'BenefitPay / QR Collection', '#a855f7', 'rgba(168,85,247,0.25)');
            }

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
                                        <a href="javascript:void(0)" onclick="viewCounterOrderDetails(${it.order_id})" style="color: #f59e0b; text-decoration: none;">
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
                                        <div style="font-size: 20px; font-weight: 900; color: #f59e0b;">${total} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${currencyCode}</span></div>
                                    </div>
                                    <button type="button" onclick="toggleCounterTotalCollectionCard('${catKey}')" id="btn-toggle-counter-${catKey}" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                        ▼ Toggle Child Table
                                    </button>
                                </div>
                            </div>

                            <div style="background: rgba(0,0,0,0.15); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                                <div><strong style="color:var(--text-color);">Food Subtotal:</strong> ${foodSub} ${currencyCode}</div>
                                <div><strong style="color:#60a5fa;">Service Fee (+):</strong> ${servFee} ${currencyCode}</div>
                                <div><strong style="color:#fbbf24;">Delivery Fee (+):</strong> ${delFee} ${currencyCode}</div>
                                <div><strong style="color:#ef4444;">Discount (-):</strong> ${discAmt} ${currencyCode}</div>
                                <div><strong style="color:#10b981;">Net Collection (=):</strong> ${total} ${currencyCode}</div>
                            </div>

                            ${catKey === 'cash' && parseFloat(catObj?.petty_cash_deduction || 0) > 0 ? `
                        <div style="background: rgba(245,158,11,0.08); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                            <div><strong style="color:var(--text-color);">Gross Cash Sales:</strong> ${parseFloat(catObj.gross_total || 0).toFixed(dec)} ${currencyCode}</div>
                            <div><strong style="color:#f59e0b;">Less Transferred to Petty Cash (-):</strong> -${parseFloat(catObj.petty_cash_deduction || 0).toFixed(dec)} ${currencyCode}</div>
                            <div><strong style="color:#10b981;">Net Cash in Drawer (=):</strong> ${total} ${currencyCode}</div>
                        </div>` : ''}
                        <div id="content-counter-${catKey}" style="overflow-x: auto; display: block;">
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
                                                ${total} ${currencyCode}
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
                                <div style="font-size: 20px; font-weight: 900; color: #f59e0b;">0.000 <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${currencyCode}</span></div>
                            </div>
                        </div>
                        <div style="padding: 25px; text-align: center; color: var(--text-muted); font-size: 13px;">
                            No online platform orders recorded in this shift window.
                        </div>
                    </div>
                `;
            }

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
                                <a href="javascript:void(0)" onclick="viewCounterOrderDetails(${sp.order_id})" style="color: #ec4899; text-decoration: none;">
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
                                <button type="button" onclick="toggleCounterTotalCollectionCard('splits')" id="btn-toggle-counter-splits" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                    ▼ Toggle Split Details
                                </button>
                            </div>
                        </div>

                        <div id="content-counter-splits" style="overflow-x: auto; display: block;">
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
                                <div style="font-size: 18px; font-weight: 900; color: ${pcNet >= 0 ? '#10b981' : '#ef4444'};">${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${currencyCode}</span></div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.5px;">Actual Petty Cash (All Shifts)</div>
                                <div style="font-size: 20px; font-weight: 900; color: ${pcAllBal >= 0 ? '#14b8a6' : '#ef4444'};">${pcAllBal >= 0 ? '+' : ''}${pcAllBal.toFixed(dec)} <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">${currencyCode}</span></div>
                            </div>
                            <button type="button" onclick="openPettyCashWindow()" style="background: rgba(16,185,129,0.16); border: 1px solid rgba(16,185,129,0.35); color: #10b981; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                + Book Petty Cash
                            </button>
                            <button type="button" onclick="toggleCounterTotalCollectionCard('petty_cash')" id="btn-toggle-counter-petty_cash" style="background: rgba(255,255,255,0.05); border: 1px solid var(--card-border); color: var(--text-muted); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; cursor: pointer;">
                                ▼ Toggle Child Table
                            </button>
                        </div>
                    </div>
                    <div style="background: rgba(0,0,0,0.15); padding: 8px 20px; font-size: 12px; display: flex; gap: 20px; flex-wrap: wrap; border-bottom: 1px solid var(--card-border); color: var(--text-muted);">
                        <div><strong style="color:#10b981;">Income (+):</strong> +${pcIncome.toFixed(dec)} ${currencyCode}</div>
                        <div><strong style="color:#ef4444;">Expense (-):</strong> -${pcExpense.toFixed(dec)} ${currencyCode}</div>
                        <div><strong style="color:${pcNet >= 0 ? '#10b981' : '#ef4444'};">Shift Net (=):</strong> ${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} ${currencyCode}</div>
                        <div><strong style="color:${pcAllBal >= 0 ? '#14b8a6' : '#ef4444'};">Actual Petty Cash (All Shifts):</strong> ${pcAllBal >= 0 ? '+' : ''}${pcAllBal.toFixed(dec)} ${currencyCode}</div>
                    </div>
                    <div id="content-counter-petty_cash" style="overflow-x: auto; display: block;">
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
                                    <td style="padding: 12px; text-align: right; font-size: 15px; color: ${pcNet >= 0 ? '#10b981' : '#ef4444'};">${pcNet >= 0 ? '+' : ''}${pcNet.toFixed(dec)} ${currencyCode}</td>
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
            switchTakeawayTab('petty-cash');
            const sec = document.getElementById('takeaway-petty-cash-section');
            if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function toggleCounterTotalCollectionCard(catKey) {
            const content = document.getElementById('content-counter-' + catKey);
            const btn = document.getElementById('btn-toggle-counter-' + catKey);
            if (!content) return;
            if (content.style.display === 'none') {
                content.style.display = 'block';
                if (btn) btn.textContent = '▼ Collapse Child Table';
            } else {
                content.style.display = 'none';
                if (btn) btn.textContent = '▶ Expand Child Table';
            }
        }

        function exportCounterTotalCollectionExcel() {
            if (!counterCurrentCollectionData) {
                Swal.fire({
                    title: 'No Data',
                    text: 'Please load a collection report before exporting.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            if (typeof XLSX !== 'undefined') {
                try {
                    const data = counterCurrentCollectionData;
                    const dec = window.PRICE_DECIMALS || 3;
                    const wsData = [];

                    wsData.push(['TOTAL COLLECTION REPORT']);
                    wsData.push(['Period:', data.period.start_formatted + ' to ' + data.period.end_formatted]);
                    wsData.push(['Generated At:', new Date().toLocaleString()]);
                    wsData.push([]);

                    wsData.push(['STREAM / PROVIDER', 'AMOUNT (' + currencyCode + ')', 'TRANSACTIONS']);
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

                    function appendCatToSheet(catTitle, catObj) {
                        if (!catObj) return;
                        wsData.push(['--- ' + catTitle.toUpperCase() + ' (Total: ' + (catObj.total || 0).toFixed(dec) + ' ' + currencyCode + ', ' + (catObj.count || 0) + ' items) ---']);
                        wsData.push(['Bill #', 'Order / Ref', 'Type', 'Date & Time', 'Cashier', 'Amount (' + currencyCode + ')', 'Notes']);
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

                    appendCatToSheet('Cash Drawer', data.categories.cash);
                    appendCatToSheet('Card Machine', data.categories.card);
                    appendCatToSheet('BenefitPay / QR', data.categories.qr);

                    if (Array.isArray(data.categories.online_providers)) {
                        data.categories.online_providers.forEach(p => {
                            wsData.push(['--- ONLINE: ' + p.name.toUpperCase() + ' (Net Total: ' + (p.total || 0).toFixed(dec) + ' ' + currencyCode + ', ' + (p.count || 0) + ' orders) ---']);
                            wsData.push(['Bill #', 'Platform Ref', 'Date & Time', 'Cashier', 'Food Subtotal', 'Service Fee', 'Delivery Fee', 'Discount', 'Net Collected (' + currencyCode + ')', 'Notes']);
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
                    wsData.push(['--- PETTY CASH TRANSACTIONS (Income: +' + parseFloat(pcExp.income_total || 0).toFixed(dec) + ' ' + currencyCode + ', Expense: -' + parseFloat(pcExp.expense_total || 0).toFixed(dec) + ' ' + currencyCode + ', Net: ' + parseFloat(pcExp.net_total || 0).toFixed(dec) + ' ' + currencyCode + ') ---']);
                    wsData.push(['Type', 'Particulars', 'Paid To / Received From', 'Category', 'Date & Time', 'Booked By', 'Amount (' + currencyCode + ')', 'Notes']);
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

            exportCounterTotalCollectionCsv();
        }

        function exportCounterTotalCollectionCsv() {
            const fromDateEl = document.getElementById('counter-tc-from-date');
            const toDateEl = document.getElementById('counter-tc-to-date');
            const fromTimeEl = document.getElementById('counter-tc-from-time');
            const toTimeEl = document.getElementById('counter-tc-to-time');

            const fromDateTime = fromDateEl ? fromDateEl.value + ' ' + (fromTimeEl ? fromTimeEl.value + ':00' : '00:00:00') : '';
            const toDateTime = toDateEl ? toDateEl.value + ' ' + (toTimeEl ? toTimeEl.value + ':59' : '23:59:59') : '';

            window.location.href = `${rootPath}/reports/total-collection/export?startDateTime=${encodeURIComponent(fromDateTime)}&endDateTime=${encodeURIComponent(toDateTime)}`;
        }

        function printCounterTotalCollection() {
            if (!counterCurrentCollectionData) {
                Swal.fire({
                    title: 'No Data',
                    text: 'Please load a collection report before printing.',
                    icon: 'warning',
                    background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                    color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                });
                return;
            }

            const data = counterCurrentCollectionData;
            const dec = window.PRICE_DECIMALS || 3;
            const containerHtml = document.getElementById('counter-tc-categories-container').innerHTML;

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
                        <div class="kpi-card"><div class="kpi-title">Cash Drawer</div><div class="kpi-val">${(data.summary.cash_total || 0).toFixed(dec)} ${currencyCode}</div></div>
                        <div class="kpi-card"><div class="kpi-title">Card Machine</div><div class="kpi-val">${(data.summary.card_total || 0).toFixed(dec)} ${currencyCode}</div></div>
                        <div class="kpi-card"><div class="kpi-title">BenefitPay / QR</div><div class="kpi-val">${(data.summary.qr_total || 0).toFixed(dec)} ${currencyCode}</div></div>
                        <div class="kpi-card"><div class="kpi-title">Online Platforms</div><div class="kpi-val">${(data.summary.online_total || 0).toFixed(dec)} ${currencyCode}</div></div>
                        <div class="kpi-card" style="border: 2px solid #059669;"><div class="kpi-title" style="color:#059669;">Grand Total</div><div class="kpi-val" style="color:#059669;">${(data.summary.grand_total || 0).toFixed(dec)} ${currencyCode}</div></div>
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

        function printOrderReceipt(orderId) {
            const printerMode = '<?= $settings['printer_mode'] ?? 'network' ?>';
            const effective = getEffectivePrinterConfig();
            const printerIp = effective.ip;
            const printerPort = effective.port;
            const bridge = getAndroidBridge();

            if (printerMode === 'browser') {
                const url = rootPath + '/print/order/' + orderId;
                window.open(url, '_blank', 'width=450,height=600,menubar=no,toolbar=no,location=no');
                return;
            }

            // Network / Silent Direct ESC/POS printing with Device-Specific IP
            fetch(rootPath + '/counter/direct-print-order/' + orderId + '?printer_ip=' + encodeURIComponent(printerIp) + '&printer_port=' + printerPort)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: '🖨️ Receipt Printed to EASY+ POS',
                                text: 'Dispatched to ' + printerIp,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    } else if (bridge && data.base64 && typeof bridge.printTcp === 'function') {
                        try {
                            const resStr = bridge.printTcp(printerIp, printerPort, data.base64);
                            let parsed = { success: false, error: 'Unknown response' };
                            try { parsed = JSON.parse(resStr); } catch (e) {}
                            if (parsed.success) {
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        icon: 'success',
                                        title: '🖨️ Receipt Printed to EASY+ POS',
                                        text: 'Dispatched to ' + printerIp,
                                        showConfirmButton: false,
                                        timer: 2000
                                    });
                                }
                            } else {
                                throw new Error(parsed.error || 'Failed to communicate with printer');
                            }
                        } catch (err) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'error',
                                    title: 'Printer error: ' + err.message,
                                    showConfirmButton: false,
                                    timer: 3500
                                });
                            }
                        }
                    } else if (window.parent && window.parent !== window && data.base64) {
                        // Relay via postMessage if running in SaNDS Driver iframe
                        window.parent.postMessage({ action: 'sands_print_escpos', base64: data.base64, printer_ip: printerIp, printer_port: printerPort }, '*');
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: '🖨️ Receipt Sent to Printer Driver',
                                text: 'Dispatched to ' + printerIp,
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'warning',
                                title: 'Printer offline (' + (data.error || 'Check printer IP: ' + printerIp) + ')',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    }
                })
                .catch(err => {
                    console.error('Direct print error:', err);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to trigger printer',
                            showConfirmButton: false,
                            timer: 2500
                        });
                    }
                });
        }
    
        // ==========================================
        // DELIVERY TRACKING & DRIVER MANAGEMENT
        // ==========================================

        function showDeliveryDriverQr() {
            const protocol = window.location.protocol;
            const host = window.location.host;
            const basePath = window.location.pathname.endsWith('/') ? window.location.pathname.slice(0, -1) : window.location.pathname;
            const rootPath = basePath.replace(/\/(admin|counter|kot)$/, '');
            const deliveryUrl = protocol + '//' + host + rootPath + '/delivery';
            
            const qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(deliveryUrl);
            
            Swal.fire({
                title: '🚴 Delivery Driver App QR',
                html: `
                    <div style="margin: 15px 0;">
                        <img src="${qrImageUrl}" alt="Delivery QR Code" style="width: 220px; height: 220px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 4px solid white;">
                        <p style="font-size: 13px; margin-top: 15px; color: var(--text-muted);">Drivers can scan this QR code with their mobile phone camera to open their dispatch terminal.</p>
                        <div style="background: rgba(0,0,0,0.05); padding: 8px 12px; border-radius: 8px; font-size: 12px; font-family: monospace; word-break: break-all; color: var(--text-color); border: 1px solid var(--card-border); margin-top: 10px;">
                            ${deliveryUrl}
                        </div>
                    </div>
                `,
                showCloseButton: true,
                showCancelButton: true,
                confirmButtonText: '🖨️ Print Poster',
                cancelButtonText: 'Close',
                confirmButtonColor: '#0284c7',
                cancelButtonColor: '#6b7280',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
            }).then((res) => {
                if (res.isConfirmed) {
                    printQrPoster(deliveryUrl, 'DELIVERY DRIVER TERMINAL', 'Scan this QR to log in and accept delivery orders');
                }
            });
        }

        function getDeliveryActionHtml(d, orderId, billId, custName, custMobile, amount) {
            const isDelivery = d && (d.delivery_status || d.delivery_id);
            if (!isDelivery) {
                return `<button onclick="openDeliveryModal(${orderId}, ${billId || 0}, '${escapeHtml(custName || '')}', '${escapeHtml(custMobile || '')}', ${amount || 0})" class="btn-action" style="background: rgba(6, 182, 212, 0.15); border: 1px solid rgba(6, 182, 212, 0.3); color: #38bdf8; margin-right: 4px; padding: 5px 10px; font-size: 11px; border-radius: 8px; cursor: pointer; transition: all 0.2s;" title="Dispatch to Delivery Driver Queue">🚴 Delivery</button>`;
            }

            const st = d.delivery_status;
            const isCod = (d.delivery_payment_type === 'cod');
            const isHandedOver = parseInt(d.delivery_cod_handed_over) === 1;
            const codAmt = parseFloat(d.delivery_cod_amount || amount || 0).toFixed(window.PRICE_DECIMALS || 3);
            const driverName = escapeHtml(d.delivery_driver_name || 'Driver');

            if (st === 'pending_pickup') {
                return `<span class="badge" style="background: rgba(2, 132, 199, 0.15); border: 1px solid rgba(2, 132, 199, 0.3); color: #38bdf8; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 700; display: inline-block; margin-right: 4px;" title="Dispatched: Waiting for a driver to accept">🚴 In Queue</span>`;
            }

            if (st === 'out_for_delivery') {
                return `<span class="badge" style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 700; display: inline-block; margin-right: 4px;" title="Accepted by ${driverName} • Out for delivery">🚴 On Way (${driverName})</span>`;
            }

            if (st === 'delivered') {
                const method = d.delivery_collection_method || 'cash';
                const isSplit = (method === 'split');
                const cashAmt = isSplit ? parseFloat(d.delivery_cash_collected_amount || 0).toFixed(window.PRICE_DECIMALS || 3) : codAmt;
                const hasCash = parseFloat(cashAmt) > 0;

                const proofBtn = d.delivery_payment_proof 
                    ? `<button type="button" onclick="viewPaymentProof('/${escapeHtml(d.delivery_payment_proof)}')" class="btn-action" style="background: rgba(2, 132, 199, 0.2); border: 1px solid #0284c7; color: #38bdf8; margin-right: 4px; padding: 5px 8px; font-size: 11px; border-radius: 8px; font-weight: 700; cursor: pointer;" title="View Customer Payment Screenshot">📷 Proof</button>` 
                    : '';

                if (isCod && !isHandedOver && hasCash) {
                    const btnLabel = isSplit ? `💵 Confirm Cash (${cashAmt})` : `💵 Confirm COD (${cashAmt})`;
                    return proofBtn + `<button onclick="confirmSingleDeliveryHandover(${d.delivery_id}, ${orderId}, '${driverName}', '${cashAmt}')" class="btn-action" style="background: rgba(234, 179, 8, 0.2); border: 1px solid #eab308; color: #eab308; margin-right: 4px; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 800; cursor: pointer; transition: all 0.2s; box-shadow: 0 0 10px rgba(234, 179, 8, 0.3);" title="Driver collected cash. Click to confirm cash handover to Counter!">${btnLabel}</button>`;
                } else if (method === 'qr_pay') {
                    return proofBtn + `<span class="badge" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 700; display: inline-block; margin-right: 4px;">✅ Delivered (BenefitPay QR)</span>`;
                } else if (method === 'card') {
                    return proofBtn + `<span class="badge" style="background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 700; display: inline-block; margin-right: 4px;">✅ Delivered (Card)</span>`;
                } else {
                    return proofBtn + `<span class="badge" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 5px 10px; font-size: 11px; border-radius: 8px; font-weight: 700; display: inline-block; margin-right: 4px;" title="Delivered successfully${isCod ? ' • Settled' : ''}">✅ Delivered</span>`;
                }
            }

            return '';
        }

        function confirmSingleDeliveryHandover(deliveryId, orderId, driverName, codAmount) {
            Swal.fire({
                title: '💵 Confirm COD Collection',
                html: `
                    <div style="text-align:center; font-size:14px; margin-top:10px;">
                        <div style="font-size:32px; margin-bottom:8px;">🤝</div>
                        <div>Driver: <strong style="color:#38bdf8;">${escapeHtml(driverName)}</strong></div>
                        <div style="font-size:22px; font-weight:800; color:var(--accent-green); margin:12px 0;">
                            ${codAmount} ${currencyCode}
                        </div>
                        <div style="color:var(--text-muted); font-size:12px; line-height:1.4;">
                            Did the driver hand over this COD cash to the counter?
                            <br>This will add to your active shift cash collection and clear the cash liability from the driver's wallet.
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Confirm & Receive Cash',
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
                                title: 'COD Cash Received! 💵',
                                text: `Received ${codAmount} ${currencyCode} from ${driverName}. Shift collection updated.`,
                                timer: 2200,
                                showConfirmButton: false
                            });
                            if (typeof fetchUnpaidBills === 'function') fetchUnpaidBills(true);
                            if (typeof fetchTakeawayDeliveryQueue === 'function') fetchTakeawayDeliveryQueue(false);
                            if (typeof fetchCompletedTakeaways === 'function') fetchCompletedTakeaways();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to confirm handover.', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Network request failed.', 'error'));
                }
            });
        }

        function viewPaymentProof(url) {
            Swal.fire({
                title: 'Customer Payment Screenshot',
                imageUrl: url,
                imageAlt: 'Payment Screen Proof',
                imageWidth: 350,
                confirmButtonColor: '#0284c7',
                confirmButtonText: 'Close'
            });
        }

        function openDeliveryModal(orderId, billId, custName, custMobile, amount) {
            Swal.fire({
                title: '🚴 Dispatch for Delivery',
                html: `
                    <div style="text-align: left; font-size: 13px;">
                        <div style="background: rgba(2, 132, 199, 0.08); border: 1px solid rgba(2, 132, 199, 0.2); border-radius: 10px; padding: 10px 14px; margin-bottom: 14px;">
                            <div style="font-weight: 700; color: #38bdf8;">Order #${orderId} • Bill #${billId || '-'}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">Amount: <strong>${parseFloat(amount || 0).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong></div>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 4px; color: var(--text-color);">Customer Mobile <span style="color:#ef4444;">* (Required)</span></label>
                            <input type="text" id="deliv-cust-mobile" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" value="${escapeHtml(custMobile || '')}" placeholder="e.g. 33123456" autofocus>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 4px; color: var(--text-color);">Customer Name (Optional)</label>
                            <input type="text" id="deliv-cust-name" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" value="${escapeHtml(custName || '')}" placeholder="Customer name">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 4px; color: var(--text-color);">Delivery Address (Optional)</label>
                            <textarea id="deliv-cust-address" class="swal2-textarea" style="width: 100%; height: 60px; margin: 0; box-sizing: border-box; resize: vertical;" placeholder="Building, Road, Block, Area..."></textarea>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 4px; color: var(--text-color);">Google Maps Link (Optional)</label>
                            <input type="text" id="deliv-maps-link" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" placeholder="https://maps.google.com/...">
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 4px; color: var(--text-color);">Driver Notes / Instructions (Optional)</label>
                            <input type="text" id="deliv-notes" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" placeholder="e.g. Call before arrival, Gate code 1234">
                        </div>

                        <div style="margin-bottom: 12px; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); border-radius: 10px; padding: 10px;">
                            <label style="font-weight: 700; display: block; margin-bottom: 8px; color: var(--text-color);">Payment Collection</label>
                            <div style="display: flex; gap: 15px;">
                                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                    <input type="radio" name="deliv-pay-type" value="paid" checked onchange="document.getElementById('deliv-cod-box').style.display='none'">
                                    <span>Already Paid</span>
                                </label>
                                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                                    <input type="radio" name="deliv-pay-type" value="cod" onchange="document.getElementById('deliv-cod-box').style.display='block'">
                                    <span>Collect on Delivery (COD)</span>
                                </label>
                            </div>
                            <div id="deliv-cod-box" style="display: none; margin-top: 10px;">
                                <label style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 4px;">COD Amount to Collect</label>
                                <input type="number" step="0.001" id="deliv-cod-amount" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" value="${parseFloat(amount || 0).toFixed(window.PRICE_DECIMALS || 3)}">
                            </div>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '🚀 Send to Driver Queue',
                confirmButtonColor: '#0284c7',
                cancelButtonColor: '#6b7280',
                background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6',
                preConfirm: () => {
                    const mobile = document.getElementById('deliv-cust-mobile').value.trim();
                    if (!mobile) {
                        Swal.showValidationMessage('Customer Mobile number is required!');
                        return false;
                    }
                    const payType = document.querySelector('input[name="deliv-pay-type"]:checked').value;
                    const codAmount = payType === 'cod' ? parseFloat(document.getElementById('deliv-cod-amount').value || 0) : 0;

                    return {
                        order_id: orderId,
                        bill_id: billId,
                        customer_mobile: mobile,
                        customer_name: document.getElementById('deliv-cust-name').value.trim(),
                        customer_address: document.getElementById('deliv-cust-address').value.trim(),
                        google_maps_link: document.getElementById('deliv-maps-link').value.trim(),
                        delivery_notes: document.getElementById('deliv-notes').value.trim(),
                        payment_type: payType,
                        cod_amount: codAmount
                    };
                }
            }).then((res) => {
                if (res.isConfirmed && res.value) {
                    const formData = new FormData();
                    Object.keys(res.value).forEach(k => formData.append(k, res.value[k]));

                    fetch(basePath + '/delivery/dispatch', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Dispatched for Delivery! 🚴',
                                text: 'The order is now available on the Delivery Driver Terminal.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            if (typeof fetchUnpaidBills === 'function') fetchUnpaidBills(true);
                            if (typeof fetchTakeawayDeliveryQueue === 'function') fetchTakeawayDeliveryQueue(false);
                            if (typeof fetchCompletedTakeaways === 'function') fetchCompletedTakeaways();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to dispatch delivery.', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Network request failed.', 'error'));
                }
            });
        }

        function openDriverHandoverModal() {
            fetch(basePath + '/delivery/pending-handovers?_=' + Date.now())
                .then(r => r.json())
                .then(data => {
                    if (!data.success || !data.drivers || data.drivers.length === 0) {
                        Swal.fire({
                            title: '💵 Driver COD Handover',
                            text: 'No drivers currently hold unhanded-over COD cash.',
                            icon: 'info',
                            confirmButtonColor: '#0284c7'
                        });
                        return;
                    }

                    let tableHtml = `
                        <div style="max-height: 400px; overflow-y: auto; text-align: left;">
                            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--card-border);">
                                        <th style="padding: 8px 4px;">Driver</th>
                                        <th style="padding: 8px 4px; text-align: center;">Orders</th>
                                        <th style="padding: 8px 4px; text-align: right;">Cash In Hand</th>
                                        <th style="padding: 8px 4px; text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    data.drivers.forEach(d => {
                        tableHtml += `
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <td style="padding: 10px 4px;">
                                    <strong>${escapeHtml(d.driver_name)}</strong>
                                    <div style="font-size: 11px; color: var(--text-muted);">@${escapeHtml(d.driver_username)}</div>
                                </td>
                                <td style="padding: 10px 4px; text-align: center;">${d.orders_count}</td>
                                <td style="padding: 10px 4px; text-align: right; font-weight: 800; color: var(--accent-orange);">
                                    ${parseFloat(d.total_cash).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}
                                </td>
                                <td style="padding: 10px 4px; text-align: right;">
                                    <button class="btn-pay" onclick="confirmDriverHandover(${d.driver_id}, '${escapeHtml(d.driver_name)}', ${d.total_cash})" style="background: var(--accent-green); border: none; color: white; padding: 6px 12px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 12px;">
                                        Receive Cash
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                    tableHtml += `</tbody></table></div>`;

                    Swal.fire({
                        title: '💵 Driver Cash Handover',
                        html: tableHtml,
                        showCloseButton: true,
                        showConfirmButton: false,
                        width: '550px',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                });
        }

        function confirmDriverHandover(driverId, driverName, amount) {
            Swal.fire({
                title: 'Confirm Cash Handover?',
                html: `Did you receive <strong>${parseFloat(amount).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong> from <strong>${escapeHtml(driverName)}</strong>?<br><br><span style="font-size:12px; color:var(--text-muted);">This cash will be credited to your active cashier shift session.</span>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Yes, Cash Received',
                cancelButtonText: 'Cancel'
            }).then(res => {
                if (res.isConfirmed) {
                    const formData = new FormData();
                    formData.append('driver_id', driverId);

                    fetch(basePath + '/delivery/confirm-handover', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Cash Handover Confirmed!',
                                html: `Received <strong>${parseFloat(data.total_cash).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</strong> across ${data.orders_count} orders.<br>Added to your active session.`,
                                confirmButtonColor: '#10b981'
                            });
                            fetchSummary();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to confirm handover.', 'error');
                        }
                    });
                }
            });
        }

        function openDriverPerformanceModal() {
            fetch(basePath + '/delivery/summary?_=' + Date.now())
                .then(r => r.json())
                .then(data => {
                    if (!data.success || !data.report || data.report.length === 0) {
                        Swal.fire('Driver Report', 'No delivery records found yet.', 'info');
                        return;
                    }

                    let tableHtml = `
                        <div style="max-height: 450px; overflow-y: auto; text-align: left;">
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
                                <thead>
                                    <tr style="border-bottom: 2px solid var(--card-border);">
                                        <th style="padding: 8px 4px;">Driver</th>
                                        <th style="padding: 8px 4px; text-align: center;">Completed</th>
                                        <th style="padding: 8px 4px; text-align: right;">Sales</th>
                                        <th style="padding: 8px 4px; text-align: right;">Cash In Hand</th>
                                        <th style="padding: 8px 4px; text-align: right;">Commission</th>
                                        <th style="padding: 8px 4px; text-align: right;">Payout</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;

                    data.report.forEach(r => {
                        tableHtml += `
                            <tr style="border-bottom: 1px solid var(--card-border);">
                                <td style="padding: 8px 4px;">
                                    <strong>${escapeHtml(r.driver_name)}</strong>
                                    <div style="font-size: 10px; color: var(--text-muted);">@${escapeHtml(r.driver_username)}</div>
                                </td>
                                <td style="padding: 8px 4px; text-align: center; font-weight: 700;">${r.completed_deliveries || 0}</td>
                                <td style="padding: 8px 4px; text-align: right;">${parseFloat(r.total_delivered_sales || 0).toFixed(window.PRICE_DECIMALS || 3)}</td>
                                <td style="padding: 8px 4px; text-align: right; color: var(--accent-orange); font-weight: 700;">${parseFloat(r.cash_in_hand || 0).toFixed(window.PRICE_DECIMALS || 3)}</td>
                                <td style="padding: 8px 4px; text-align: right; color: var(--accent-green); font-weight: 800;">${parseFloat(r.commission_balance || 0).toFixed(window.PRICE_DECIMALS || 3)}</td>
                                <td style="padding: 8px 4px; text-align: right;">
                                    ${parseFloat(r.commission_balance || 0) > 0 ? `
                                        <button class="btn-pay" onclick="promptDriverPayout(${r.driver_id}, '${escapeHtml(r.driver_name)}', ${r.commission_balance})" style="background: #a855f7; border: none; color: white; padding: 4px 8px; border-radius: 6px; font-weight: 700; font-size: 11px; cursor: pointer;">
                                            Pay
                                        </button>
                                    ` : '<span style="color:var(--text-muted); font-size:11px;">Settled</span>'}
                                </td>
                            </tr>
                        `;
                    });

                    tableHtml += `</tbody></table></div>`;

                    Swal.fire({
                        title: '📊 Delivery Drivers Performance',
                        html: tableHtml,
                        showCloseButton: true,
                        showConfirmButton: false,
                        width: '700px',
                        background: document.body.classList.contains('light-theme') ? '#fff' : '#111827',
                        color: document.body.classList.contains('light-theme') ? '#1f2937' : '#f3f4f6'
                    });
                });
        }

        function promptDriverPayout(driverId, driverName, maxBalance) {
            Swal.fire({
                title: 'Driver Commission Payout',
                html: `
                    <div style="text-align: left; font-size: 13px;">
                        <div>Driver: <strong>${escapeHtml(driverName)}</strong></div>
                        <div style="margin-bottom: 12px; color: var(--accent-green); font-weight: 700;">Available Balance: ${parseFloat(maxBalance).toFixed(window.PRICE_DECIMALS || 3)} ${currencyCode}</div>
                        <label style="font-weight: 700; display: block; margin-bottom: 4px;">Payout Amount</label>
                        <input type="number" step="0.001" id="payout-amount" class="swal2-input" style="width: 100%; margin: 0 0 12px 0; box-sizing: border-box;" value="${parseFloat(maxBalance).toFixed(window.PRICE_DECIMALS || 3)}" max="${maxBalance}">
                        <label style="font-weight: 700; display: block; margin-bottom: 4px;">Notes / Receipt (Optional)</label>
                        <input type="text" id="payout-notes" class="swal2-input" style="width: 100%; margin: 0; box-sizing: border-box;" placeholder="e.g. Paid in cash by cashier">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#a855f7',
                confirmButtonText: 'Record Payout & Deduct Wallet',
                preConfirm: () => {
                    const amt = parseFloat(document.getElementById('payout-amount').value || 0);
                    if (amt <= 0 || amt > maxBalance) {
                        Swal.showValidationMessage(`Please enter an amount between 0.001 and ${maxBalance}`);
                        return false;
                    }
                    return {
                        driver_id: driverId,
                        amount: amt,
                        notes: document.getElementById('payout-notes').value.trim()
                    };
                }
            }).then(res => {
                if (res.isConfirmed && res.value) {
                    const formData = new FormData();
                    formData.append('driver_id', res.value.driver_id);
                    formData.append('amount', res.value.amount);
                    formData.append('notes', res.value.notes);

                    fetch(basePath + '/delivery/payout', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Payout Recorded', 'Driver commission wallet balance deducted.', 'success');
                            openDriverPerformanceModal();
                        } else {
                            Swal.fire('Error', data.error || 'Failed to record payout.', 'error');
                        }
                    });
                }
            });
        }

    </script>

    <!-- Counter Order Details Modal -->
    <div id="counter-order-details-modal" class="modal" style="display: none; z-index: 1200;">
        <div class="modal-content" style="max-width: 650px; width: 95%; text-align: left; max-height: 90vh; display: flex; flex-direction: column; padding: 25px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border); padding-bottom: 12px; margin-bottom: 15px;">
                <div>
                    <h3 id="counter-modal-order-title" style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-color);">📋 Order Details</h3>
                    <div id="counter-modal-order-badges" style="display: flex; gap: 8px; margin-top: 6px; flex-wrap: wrap;"></div>
                </div>
                <button onclick="closeCounterOrderDetailsModal()" style="background: none; border: none; font-size: 24px; color: var(--text-muted); cursor: pointer; line-height: 1;">&times;</button>
            </div>

            <!-- Order Meta Info -->
            <div id="counter-modal-order-meta" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 12px 15px; margin-bottom: 15px; display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px; font-size: 13px;">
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
                    <tbody id="counter-modal-items-body">
                    </tbody>
                </table>
            </div>

            <!-- Totals Breakdown -->
            <div id="counter-modal-totals-box" style="background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 12px 15px; margin-bottom: 15px; font-size: 13px;">
            </div>

            <!-- Modal Actions -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; border-top: 1px solid var(--card-border); padding-top: 15px;">
                <div style="margin-right: auto; display: flex; gap: 8px;">
                    <?php if (in_array(($_SESSION['username'] ?? ''), ['superadmin', 'admin', 'counter']) || in_array(($_SESSION['user_role'] ?? $_SESSION['role'] ?? ''), ['admin', 'counter', 'cashier'])): ?>
                        <button type="button" id="counter-modal-cancel-btn" onclick="cancelCurrentCounterModalTransaction()" style="background: rgba(245,158,11,0.15); color: #f59e0b; border: 1px solid rgba(245,158,11,0.3); padding: 10px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <span>🚫</span> Cancel Order
                        </button>
                    <?php endif; ?>
                    <?php if (($_SESSION['username'] ?? '') === 'superadmin'): ?>
                        <button type="button" id="counter-modal-delete-btn" onclick="deleteCurrentCounterModalTransaction()" style="background: #ef4444; color: white; padding: 10px 18px; border-radius: 8px; border: none; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);">
                            <span>🗑️</span> Delete Transaction
                        </button>
                    <?php endif; ?>
                </div>
                <button type="button" class="modal-close" onclick="closeCounterOrderDetailsModal()" style="margin-top: 0; padding: 10px 20px;">Close</button>
                <button type="button" id="counter-modal-print-btn" class="btn-pay" style="padding: 10px 22px; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; background: var(--primary-grad); color: white; border: none; border-radius: 10px; cursor: pointer;">
                    <span>🖨️</span> Print Receipt (Thermal)
                </button>
            </div>
        </div>
    </div>

    <!-- Online Order Modal -->
    <div id="online-order-modal" class="modal">
        <div class="modal-content" style="max-width: 400px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--card-border); padding-bottom: 10px; margin-bottom: 15px;">
                <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;"><span style="font-size:20px;">🌐</span> New Online Order</h3>
                <button onclick="closeOnlineOrderModal()" style="background: transparent; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted);">&times;</button>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 15px; text-align: left;">
                    <label style="display: block; margin-bottom: 5px; color: var(--text-muted);">Select Platform</label>
                    <select id="oo-platform" style="width: 100%; padding: 10px; border-radius: 8px; background: rgba(0,0,0,0.05); border: 1px solid var(--card-border); color: var(--text-color);">
                        <option value="">-- Select Platform --</option>
                        <?php if(!empty($platforms)): foreach($platforms as $p): 
                            $m = (float)($p['markup_percent'] ?? 0);
                            $mLabel = $m > 0 ? ' (+' . number_format($m, 0) . '%)' : '';
                        ?>
                            <option value="<?= $p['id'] ?>" data-markup="<?= $m ?>"><?= htmlspecialchars($p['name']) . $mLabel ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
                <div style="margin-bottom: 15px; text-align: left;">
                    <label style="display: block; margin-bottom: 5px; color: var(--text-muted);">Platform Order Number</label>
                    <input type="text" id="oo-number" placeholder="e.g. Z-98321" style="width: 100%; padding: 10px; border-radius: 8px; background: rgba(0,0,0,0.05); border: 1px solid var(--card-border); color: var(--text-color);">
                </div>
                <div style="margin-bottom: 15px; text-align: left;">
                    <label style="display: block; margin-bottom: 5px; color: var(--text-muted);">Customer Name (Optional)</label>
                    <input type="text" id="oo-cust-name" placeholder="John Doe" style="width: 100%; padding: 10px; border-radius: 8px; background: rgba(0,0,0,0.05); border: 1px solid var(--card-border); color: var(--text-color);">
                </div>
                <div style="margin-bottom: 25px; text-align: left;">
                    <label style="display: block; margin-bottom: 5px; color: var(--text-muted);">Customer Mobile (Optional)</label>
                    <input type="text" id="oo-cust-mobile" placeholder="+973..." style="width: 100%; padding: 10px; border-radius: 8px; background: rgba(0,0,0,0.05); border: 1px solid var(--card-border); color: var(--text-color);">
                </div>
                <button onclick="createOnlineOrder()" style="width: 100%; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; margin-top: 10px; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(99, 102, 241, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(99, 102, 241, 0.4)';">Create Order & Add Items</button>
            </div>
        </div>
    </div>
</body>
</html>
