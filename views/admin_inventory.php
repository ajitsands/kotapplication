<style>
    .btn-secondary:hover { background: rgba(0,0,0,0.1) !important; }

    /* Custom Tooltip */
    .custom-tooltip {
        position: relative;
        display: inline-flex;
        cursor: pointer;
    }

    .custom-tooltip .custom-tooltip-content {
        visibility: hidden;
        opacity: 0;
        width: max-content;
        min-width: 150px;
        background: #1e293b;
        color: #fff;
        text-align: left;
        border-radius: 8px;
        padding: 12px 14px;
        position: absolute;
        z-index: 99999;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        pointer-events: none;
        font-size: 13px;
        line-height: 1.5;
    }

    .custom-tooltip .custom-tooltip-content::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -6px;
        border-width: 6px;
        border-style: solid;
        border-color: #1e293b transparent transparent transparent;
    }

    .custom-tooltip:hover .custom-tooltip-content {
        visibility: visible;
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    .tooltip-header {
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tooltip-body {
        color: #cbd5e1;
        font-size: 13px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .tooltip-body strong {
        color: #fff;
    }
</style>
<div id="inventory" class="tab-content">
    <div class="panel-card">
        <div class="panel-title">
            <span>Inventory Stock</span>
            <div style="display: flex; gap: 8px; flex-wrap: wrap; justify-content: flex-end;">
                <button class="btn-primary" onclick="$('#importItemsModal').css('display', 'flex').hide().fadeIn();" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; border: 1px solid rgba(99, 102, 241, 0.2); box-shadow: none; font-size: 13px; padding: 6px 12px; height: auto;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px; vertical-align: middle;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    Import Items
                </button>
                <button class="btn-primary" onclick="$('#importStockModal').css('display', 'flex').hide().fadeIn();" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); box-shadow: none; font-size: 13px; padding: 6px 12px; height: auto;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px; vertical-align: middle;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    Import Stock
                </button>
                <button class="btn-primary" onclick="openInventoryMetaModal();" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3); box-shadow: none; font-size: 13px; padding: 6px 12px; height: auto;">
                    ⚙ Units &amp; Categories
                </button>
                <button class="btn-primary" onclick="fetchSuppliersForSelect(); $('#inventoryForm')[0].reset(); $('#inv_id').val(''); $('#inventoryModalTitle').html('<svg width=\'22\' height=\'22\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' stroke-width=\'2\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><path d=\'M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z\'></path><line x1=\'7\' y1=\'7\' x2=\'7.01\' y2=\'7\'></line></svg> Add Inventory Item'); $('#inventoryModal').css('display', 'flex').hide().fadeIn();" style="margin-left: 10px;">Add New Item</button>
                <button class="btn-primary" style="background:#10b981;" onclick="fetchSuppliersForSelect(); $('#stock_items_container').empty(); addStockItemRow(); $('#stockModal').css('display', 'flex').hide().fadeIn();">Add Stock (Purchase)</button>
                <button class="btn-primary" style="background:#f59e0b; margin-left: 10px;" onclick="openManualConsumeModal();">− Manual Consumption / Expire</button>
                <button class="btn-primary" style="background:#6366f1; margin-left: 10px;" onclick="openConsumptionReportModal();">📊 Consumption Report</button>
                <button class="btn-primary" style="background:#ef4444; margin-left: 10px;" onclick="openDamageReportModal();">Damage Report</button>
            </div>
        </div>
        <table class="dataTable" id="inventoryTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Min Qty</th>
                    <th>Unit</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Total Value</th>
                    <th>Next Expiry</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <th colspan="8" style="text-align: right; font-weight: bold;">Grand Total Value:</th>
                    <th id="grandTotalValue" style="text-align: right; font-weight: bold; color: #3b82f6;">0.000</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Item Modal -->
<div class="modal" id="inventoryModal" style="z-index: 10050;">
    <div class="modal-content" style="max-width: 600px; padding: 0; overflow: hidden;">
        <div style="background: var(--primary-grad); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="margin: 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;" id="inventoryModalTitle">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                Add Inventory Item
            </h3>
            <button type="button" onclick="$('#inventoryModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form id="inventoryForm" style="padding: 30px;">
            <input type="hidden" name="id" id="inv_id">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Item Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" id="inv_name" class="form-input" placeholder="e.g. Tomato, Burger Bun, Milk" required>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Category <span style="color: var(--text-muted); font-weight: 400; font-size: 12px;">(Optional)</span></label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <select name="category" id="inv_category" class="form-input" style="cursor: pointer; flex: 1;">
                            <option value="">-- No Category (Optional) --</option>
                            <?php
                                $customInvCats = explode(',', $settings['custom_inventory_categories'] ?? '');
                                foreach ($customInvCats as $cat) {
                                    $cat = trim($cat);
                                    if ($cat !== '') {
                                        echo "<option value=\"" . htmlspecialchars($cat) . "\">" . htmlspecialchars($cat) . "</option>";
                                    }
                                }
                            ?>
                        </select>
                        <button type="button" onclick="quickAddInventoryCategory()" class="btn-primary" style="padding: 8px 12px; font-size: 12px; white-space: nowrap; height: auto;" title="Add New Category">+ Add</button>
                    </div>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Unit of Measurement</label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <select name="unit" id="inv_unit" class="form-input" style="cursor: pointer; flex: 1;">
                            <?php
                                $customUnits = explode(',', $settings['custom_units'] ?? 'Nos, Box, Packet, Gram, KG, Litre, ML');
                                foreach ($customUnits as $u) {
                                    $u = trim($u);
                                    if ($u !== '') {
                                        echo "<option value=\"" . htmlspecialchars($u) . "\">" . htmlspecialchars($u) . "</option>";
                                    }
                                }
                            ?>
                        </select>
                        <button type="button" onclick="quickAddInventoryUnit()" class="btn-primary" style="padding: 8px 12px; font-size: 12px; white-space: nowrap; height: auto;" title="Add New Unit">+ Add</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Minimum Qty Level <span style="color: var(--text-muted); font-weight: 400; font-size: 12px;">(Optional)</span></label>
                    <input type="number" step="0.001" name="min_stock_level" id="inv_min_stock" class="form-input" placeholder="e.g. 10.0">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Buying Price (Per Unit)</label>
                    <div style="position: relative;">
                        <div style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: bold; color: var(--text-muted); font-size: 13px;"><?= htmlspecialchars($settings['currency_code'] ?? '$') ?></div>
                        <input type="number" step="0.001" name="buying_price_per_unit" id="inv_buy" class="form-input" style="padding-left: 48px;" placeholder="0.00" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Selling Price</label>
                    <div style="position: relative;">
                        <div style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-weight: bold; color: var(--text-muted); font-size: 13px;"><?= htmlspecialchars($settings['currency_code'] ?? '$') ?></div>
                        <input type="number" step="0.001" name="selling_price" id="inv_sell" class="form-input" style="padding-left: 48px;" placeholder="0.00" required>
                    </div>
                </div>
            </div>

            
            <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid var(--card-border); padding-top: 25px;">
                <button type="button" class="modal-close" onclick="$('#inventoryModal').fadeOut();" style="margin: 0; padding: 12px 25px; border-radius: 12px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn-primary" style="margin: 0; padding: 12px 30px; border-radius: 12px; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px rgba(99,102,241,0.3);">Save Item Details</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Stock Modal -->
<div class="modal" id="stockModal">
    <div class="modal-content" style="width: 90%; max-width: 800px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="margin: 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Register Purchase (Add Stock)
            </h3>
            <button type="button" onclick="$('#stockModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form id="stockForm" style="padding: 25px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Supplier (Optional)</label>
                    <select name="supplier_id" id="stock_supplier_id" class="form-input" style="cursor: pointer;">
                        <option value="">-- No Supplier --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: var(--text-color);">Invoice Number / Notes</label>
                    <input type="text" name="notes" class="form-input" placeholder="e.g. INV-2023-001">
                </div>
            </div>
            
            <div style="margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                <label class="form-label" style="font-weight: 600; color: var(--text-color); margin: 0;">Items Received <span style="color: #ef4444;">*</span></label>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <button type="button" class="btn-primary" style="padding: 8px 14px; font-size: 13px; height: auto; background: rgba(99, 102, 241, 0.12); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); box-shadow: none;" onclick="openQuickNewItemFromStock()">
                        + New Inventory Item
                    </button>
                    <button type="button" class="btn-primary" style="padding: 8px 16px; font-size: 13px; height: auto;" onclick="addStockItemRow()">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px; vertical-align: middle;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Add Row
                    </button>
                </div>
            </div>
            
            <div style="max-height: 350px; overflow-y: auto; margin-bottom: 20px; border: 1px solid var(--card-border); border-radius: 8px; padding: 15px; background: #f9fafb;" id="stock_items_container">
                <!-- Dynamic rows here -->
            </div>
            
            <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid var(--card-border); padding-top: 25px;">
                <button type="button" class="modal-close" onclick="$('#stockModal').fadeOut();" style="margin: 0; padding: 12px 25px; border-radius: 12px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn-primary" style="background: #10b981; margin: 0; padding: 12px 30px; border-radius: 12px; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);">Confirm Stock Entry</button>
            </div>
        </form>
    </div>
</div>

<!-- Import Items Modal -->
<div class="modal" id="importItemsModal">
    <div class="modal-content" style="max-width: 500px; padding: 0; overflow: hidden;">
        <div style="background: var(--primary-grad); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="margin: 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                Import Inventory Items
            </h3>
            <button type="button" onclick="$('#importItemsModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form id="importItemsForm" style="padding: 30px;" enctype="multipart/form-data">
            <div style="margin-bottom: 20px; text-align: center;">
                <a href="/admin/inventory/items/template" target="_blank" class="btn-secondary" style="display: inline-block; text-decoration: none;">Download CSV Template</a>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 10px;">Download the template, fill it with your items, and upload it below. Existing items with the same name will be updated.</p>
            </div>
            
            <div class="form-group" style="margin-bottom: 25px;">
                <label class="form-label" style="font-weight: 600; color: var(--text-color);">Upload CSV File <span style="color: #ef4444;">*</span></label>
                <input type="file" name="csv_file" class="form-input" accept=".csv" required style="padding: 10px;">
            </div>
            
            <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid var(--card-border); padding-top: 25px;">
                <button type="button" class="modal-close" onclick="$('#importItemsModal').fadeOut();" style="margin: 0; padding: 12px 25px; border-radius: 12px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn-primary" style="margin: 0; padding: 12px 30px; border-radius: 12px; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px rgba(59,130,246,0.3);">Upload & Import</button>
            </div>
        </form>
    </div>
</div>

<!-- Import Stock Modal -->
<div class="modal" id="importStockModal">
    <div class="modal-content" style="max-width: 500px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="margin: 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                Import Stock Additions
            </h3>
            <button type="button" onclick="$('#importStockModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <form id="importStockForm" style="padding: 30px;" enctype="multipart/form-data">
            <div style="margin-bottom: 20px; text-align: center;">
                <a href="/admin/inventory/stock/template" target="_blank" class="btn-secondary" style="display: inline-block; text-decoration: none;">Download CSV Template</a>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 10px;">Download the template, fill it with your purchase details, and upload it below. Stock will be added to the matching Item Names.</p>
            </div>
            
            <div class="form-group" style="margin-bottom: 25px;">
                <label class="form-label" style="font-weight: 600; color: var(--text-color);">Upload CSV File <span style="color: #ef4444;">*</span></label>
                <input type="file" name="csv_file" class="form-input" accept=".csv" required style="padding: 10px;">
            </div>
            
            <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid var(--card-border); padding-top: 25px;">
                <button type="button" class="modal-close" onclick="$('#importStockModal').fadeOut();" style="margin: 0; padding: 12px 25px; border-radius: 12px; font-weight: 600;">Cancel</button>
                <button type="submit" class="btn-primary" style="background:#10b981; margin: 0; padding: 12px 30px; border-radius: 12px; font-weight: 600; font-size: 15px; box-shadow: 0 10px 25px rgba(16,185,129,0.3);">Upload & Import</button>
            </div>
        </form>
    </div>
</div>

<!-- Damaged Stock Report Modal -->
<div class="modal" id="damageReportModal">
    <div class="modal-content" style="width: 90%; max-width: 1000px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h3 style="margin: 0 0 5px 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    Damaged Stock Report
                </h3>
                <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 13px;">Item Wise Grouped Value</p>
            </div>
            <button type="button" onclick="$('#damageReportModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <div style="padding: 20px; background: rgba(239, 68, 68, 0.05); border-bottom: 1px solid var(--card-border);">
            <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">From Date</label>
                    <input type="date" id="damageStartDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">To Date</label>
                    <input type="date" id="damageEndDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
                </div>
                <div style="align-self: flex-end;">
                    <button type="button" class="btn-primary" onclick="reloadDamageReportTable()" style="padding: 6px 16px; height: auto; background: #ef4444; box-shadow: 0 4px 10px rgba(239,68,68,0.2);">Filter</button>
                    <button type="button" class="btn-secondary" onclick="$('#damageStartDate').val(''); $('#damageEndDate').val(''); reloadDamageReportTable();" style="padding: 6px 16px; height: auto; margin-left: 5px; background: rgba(0,0,0,0.05); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; font-weight: 600;">Clear</button>
                </div>
            </div>
        </div>

        <div style="padding: 20px;">
            <table class="dataTable" id="damageReportTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Unit</th>
                        <th>Buying Price / Unit</th>
                        <th>Total Qty Damaged</th>
                        <th>Total Value Damaged</th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" style="text-align: right; font-weight: bold;">Grand Total Damaged Value:</th>
                        <th id="grandTotalDamageValue" style="text-align: right; font-weight: bold; color: #ef4444;">0.000</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Stock Consumption & Movement Report Modal -->
<div class="modal" id="consumptionReportModal">
    <div class="modal-content" style="width: 94%; max-width: 1120px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); padding: 22px 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <h3 style="margin: 0 0 4px 0; color: white; font-size: 18px;">📊 Stock Consumption &amp; Movement Report</h3>
                <p style="margin: 0; color: rgba(255,255,255,0.85); font-size: 13px;">Search Manual Consumption, Expire/Damage, KOT Consumption &amp; Purchases between dates</p>
            </div>
            <button type="button" onclick="$('#consumptionReportModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">✕</button>
        </div>

        <div style="padding: 16px 22px; background: rgba(99, 102, 241, 0.05); border-bottom: 1px solid var(--card-border); display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">From Date</label>
                    <input type="date" id="consStartDate" class="form-input" style="padding: 6px 10px; height: auto;">
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">To Date</label>
                    <input type="date" id="consEndDate" class="form-input" style="padding: 6px 10px; height: auto;">
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">Type</label>
                    <select id="consTypeFilter" class="form-input" style="padding: 6px 10px; height: auto;">
                        <option value="manual_all">Manual Consumption &amp; Expire</option>
                        <option value="consumption">Manual Consumption Only</option>
                        <option value="expired">Expire / Damage Only</option>
                        <option value="kot">KOT Consumption</option>
                        <option value="purchase">Purchases (+)</option>
                        <option value="all">All Movements</option>
                    </select>
                </div>
                <button type="button" class="btn-primary" onclick="reloadConsumptionReportTable()" style="padding: 7px 16px; height: auto;">Filter</button>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button type="button" onclick="exportConsumptionReportExcel()" class="btn-primary" style="padding: 7px 14px; height: auto; background: #059669;">📥 Export Excel (.xlsx)</button>
                <button type="button" onclick="printConsumptionReportPDF()" class="btn-primary" style="padding: 7px 14px; height: auto; background: #dc2626;">🖨️ Print / PDF</button>
            </div>
        </div>

        <div style="padding: 20px; max-height: 68vh; overflow-y: auto;">
            <table class="dataTable" id="consumptionReportTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th style="text-align: right;">Quantity</th>
                        <th>Unit</th>
                        <th style="text-align: right;">Value</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody id="consumptionReportBody"></tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" style="text-align: right; font-weight: bold;">Total Value:</th>
                        <th id="consTotalValue" style="text-align: right; font-weight: bold; color: #6366f1;">0.000</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- History Modal -->
<div class="modal" id="historyModal">
    <div class="modal-content" style="width: 90%; max-width: 1000px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); padding: 25px 30px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h3 style="margin: 0 0 5px 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Stock History
                </h3>
                <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 13px;">Item: <strong id="historyItemName" style="color: white; font-weight: 700;"></strong></p>
            </div>
            <button type="button" onclick="$('#historyModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <div style="padding: 20px; background: rgba(139, 92, 246, 0.05); border-bottom: 1px solid var(--card-border);">
            <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">From Date</label>
                    <input type="date" id="historyStartDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
                </div>
                <div>
                    <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">To Date</label>
                    <input type="date" id="historyEndDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
                </div>
                <div style="align-self: flex-end;">
                    <button type="button" class="btn-primary" onclick="reloadHistoryTable()" style="padding: 6px 16px; height: auto; background: #8b5cf6; box-shadow: 0 4px 10px rgba(139,92,246,0.2);">Filter</button>
                    <button type="button" class="btn-secondary" onclick="$('#historyStartDate').val(''); $('#historyEndDate').val(''); reloadHistoryTable();" style="padding: 6px 16px; height: auto; margin-left: 5px; background: rgba(0,0,0,0.05); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; font-weight: 600;">Clear</button>
                </div>
                <div style="flex-grow: 1; display: flex; justify-content: flex-end; gap: 20px;">
                    <div style="background: white; padding: 8px 15px; border-radius: 8px; text-align: right; border: 1px solid var(--card-border); box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Opening Stock</div>
                        <div id="historyOpeningStock" style="font-size: 18px; font-weight: bold; color: var(--text-color);">-</div>
                    </div>
                    <div style="background: white; padding: 8px 15px; border-radius: 8px; text-align: right; border: 1px solid var(--card-border); box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Closing Stock</div>
                        <div id="historyClosingStock" style="font-size: 18px; font-weight: bold; color: var(--accent-green);">-</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="padding: 20px;">
            <table class="dataTable" id="historyTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Qty</th>
                        <th>Price/Unit</th>
                        <th>Expiry</th>
                        <th>Supplier/Chef</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Exp History Modal -->
<div class="modal" id="expHistoryModal">
    <div class="modal-content" style="width: 90%; max-width: 1100px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); padding: 20px 25px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h3 style="margin: 0 0 4px 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Expiry History
                </h3>
                <p style="margin: 0; color: rgba(255,255,255,0.85); font-size: 13px;">Item: <strong id="expHistoryItemName" style="color: white; font-weight: 700;"></strong></p>
            </div>
            <button type="button" onclick="$('#expHistoryModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        
        <div style="padding: 15px 20px; background: rgba(0,0,0,0.02); border-bottom: 1px solid var(--card-border); display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            <div>
                <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">From Date</label>
                <input type="date" id="expHistoryStartDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
            </div>
            <div>
                <label style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 4px; font-weight: 600;">To Date</label>
                <input type="date" id="expHistoryEndDate" class="form-input" style="padding: 6px 12px; height: auto; background: white; border-color: var(--card-border);">
            </div>
            <div style="align-self: flex-end; display: flex; gap: 6px; flex-wrap: wrap;">
                <button type="button" class="btn-primary" onclick="reloadExpHistoryTable()" style="padding: 6px 16px; height: auto; background: #0284c7; box-shadow: 0 4px 10px rgba(2,132,199,0.2);">Filter</button>
                <button type="button" class="btn-secondary" onclick="resetExpHistoryDates()" style="padding: 6px 14px; height: auto; background: rgba(0,0,0,0.05); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; font-weight: 600;">Default (Last 10 Days)</button>
                <button type="button" class="btn-secondary" onclick="clearExpHistoryDates()" style="padding: 6px 14px; height: auto; background: rgba(0,0,0,0.05); color: var(--text-color); border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; font-weight: 600;">Show All</button>
            </div>
        </div>
        
        <div style="padding: 20px;">
            <table class="dataTable" id="expHistoryTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Purchase Date</th>
                        <th>Supplier</th>
                        <th>Qty</th>
                        <th>Expiry Date</th>
                        <th>Days to Expire</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Manage Inventory Units & Categories Modal -->
<div class="modal" id="inventoryMetaModal">
    <div class="modal-content" style="width: 92%; max-width: 720px; padding: 0; overflow: hidden;">
        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 22px 28px; display: flex; align-items: center; justify-content: space-between;">
            <h3 style="margin: 0; color: white; display: flex; align-items: center; gap: 10px; font-size: 18px;">
                ⚙ Manage Inventory Units &amp; Categories
            </h3>
            <button type="button" onclick="$('#inventoryMetaModal').fadeOut();" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div style="padding: 25px; display: grid; grid-template-columns: 1fr 1fr; gap: 22px;">
            <div style="border: 1px solid var(--card-border); border-radius: 12px; padding: 16px; background: rgba(255,255,255,0.02);">
                <h4 style="margin: 0 0 12px 0; font-size: 15px; color: var(--text-color);">Units of Measurement</h4>
                <div style="display: flex; gap: 8px; margin-bottom: 14px;">
                    <input type="text" id="new_meta_unit_input" class="form-input" placeholder="e.g. Tray, Dozen, Can" style="margin-bottom: 0; flex: 1;" onkeydown="if(event.key==='Enter'){event.preventDefault(); addInventoryMeta('unit');}">
                    <button type="button" class="btn-primary" style="padding: 8px 14px; font-size: 13px; white-space: nowrap;" onclick="addInventoryMeta('unit')">Add</button>
                </div>
                <div id="inv_units_chip_list" style="display: flex; flex-wrap: wrap; gap: 8px; max-height: 220px; overflow-y: auto;"></div>
            </div>
            <div style="border: 1px solid var(--card-border); border-radius: 12px; padding: 16px; background: rgba(255,255,255,0.02);">
                <h4 style="margin: 0 0 12px 0; font-size: 15px; color: var(--text-color);">Inventory Categories <span style="font-weight: 400; font-size: 12px; color: var(--text-muted);">(Optional)</span></h4>
                <div style="display: flex; gap: 8px; margin-bottom: 14px;">
                    <input type="text" id="new_meta_cat_input" class="form-input" placeholder="e.g. Vegetables, Meat, Dairy" style="margin-bottom: 0; flex: 1;" onkeydown="if(event.key==='Enter'){event.preventDefault(); addInventoryMeta('category');}">
                    <button type="button" class="btn-primary" style="padding: 8px 14px; font-size: 13px; white-space: nowrap;" onclick="addInventoryMeta('category')">Add</button>
                </div>
                <div id="inv_cats_chip_list" style="display: flex; flex-wrap: wrap; gap: 8px; max-height: 220px; overflow-y: auto;"></div>
            </div>
        </div>
        <div style="padding: 15px 25px; border-top: 1px solid var(--card-border); display: flex; justify-content: flex-end;">
            <button type="button" class="modal-close" onclick="$('#inventoryMetaModal').fadeOut();" style="margin: 0; padding: 10px 24px; border-radius: 10px; font-weight: 600;">Done</button>
        </div>
    </div>
</div>

<script>
let inventoryTable;
function loadInventory() {
    loadInventoryMeta();
    if ($.fn.DataTable.isDataTable('#inventoryTable')) {
        $('#inventoryTable').DataTable().ajax.reload();
        populateItemSelect();
        return;
    }
    inventoryTable = $('#inventoryTable').DataTable({
        ajax: '/admin/inventory/items/list',
        footerCallback: function (row, data, start, end, display) {
            let api = this.api();
            // Calculate total for all pages
            let total = api.data().reduce(function (a, b) {
                let stock = parseFloat(b.current_stock || 0);
                let price = parseFloat(b.selling_price || 0);
                return a + (stock * price);
            }, 0);
            
            // Update footer
            $(api.column(8).footer()).html(
                total.toFixed(3)
            );
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            {
                data: 'category',
                render: function(data) {
                    if (!data) return '<span style="color: var(--text-muted);">-</span>';
                    return `<span style="background: rgba(99, 102, 241, 0.12); color: #818cf8; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 600;">${$('<div>').text(data).html()}</span>`;
                }
            },
            { 
                data: 'current_stock',
                render: function(data, type, row) {
                    let stock = parseFloat(data);
                    let minStock = parseFloat(row.min_stock_level || 0);
                    
                    if (minStock > 0) {
                        let percent = stock / minStock;
                        if (percent <= 0.25) {
                            return `<span style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;" title="Critical Low Stock! (<= 25% of Minimum)">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        ${stock}
                                    </span>`;
                        } else if (percent <= 0.5) {
                            return `<span style="background: rgba(249, 115, 22, 0.1); color: #f97316; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;" title="Low Stock! (<= 50% of Minimum)">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        ${stock}
                                    </span>`;
                        } else if (percent <= 1.0) {
                            return `<span style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;" title="Below Minimum Level">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                        ${stock}
                                    </span>`;
                        } else {
                            return `<span style="color: var(--accent-green); font-weight: 600;">${stock}</span>`;
                        }
                    } else {
                        if (stock <= 0) {
                            return `<span style="background: rgba(239, 68, 68, 0.1); color: var(--accent-red); padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        ${stock}
                                    </span>`;
                        }
                        return `<span style="color: var(--accent-green); font-weight: 600;">${stock}</span>`;
                    }
                }
            },
            {
                data: 'min_stock_level',
                render: function(data) {
                    let minStock = parseFloat(data || 0);
                    return minStock > 0 ? `<span style="color: var(--text-muted); font-size: 13px;">${minStock}</span>` : '-';
                }
            },
            { data: 'unit' },
            { data: 'buying_price_per_unit' },
            { data: 'selling_price' },
            {
                data: null,
                render: function(data, type, row) {
                    let stock = parseFloat(row.current_stock || 0);
                    let sellPrice = parseFloat(row.selling_price || 0);
                    let totalValue = stock * sellPrice;
                    return `<div style="text-align: right; font-weight: 600; color: #3b82f6;">${totalValue.toFixed(3)}</div>`;
                }
            },
            {
                data: 'nearest_expiry',
                render: function(data, type, row) {
                    if (!data) return '-';
                    let expDate = new Date(data);
                    let today = new Date();
                    today.setHours(0,0,0,0);
                    let diffTime = expDate - today;
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    let parts = data.split('-');
                    let formatted = parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : data;
                    let qtyStr = row.expiring_qty ? ` | Qty: ${parseFloat(row.expiring_qty)}` : '';
                    let unitStr = row.unit || '';
                    
                    if (diffDays < 0) {
                        return `<div class="custom-tooltip">
                                    <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; border: 1px solid rgba(239, 68, 68, 0.2);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                        ${formatted}${qtyStr}
                                    </span>
                                    <div class="custom-tooltip-content" style="border-top: 3px solid #ef4444;">
                                        <div class="tooltip-header" style="color: #fca5a5;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg> EXPIRED BATCH</div>
                                        <div class="tooltip-body">
                                            <div>Date: <strong>${formatted}</strong></div>
                                            <div>Quantity: <strong>${parseFloat(row.expiring_qty || 0)} ${unitStr}</strong></div>
                                            <div style="color: #ef4444; font-weight: 600; margin-top: 4px;">Expired ${Math.abs(diffDays)} days ago</div>
                                        </div>
                                    </div>
                                </div>`;
                    } else if (diffDays <= 7) {
                        return `<div class="custom-tooltip">
                                    <span style="background: rgba(249, 115, 22, 0.1); color: #f97316; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; border: 1px solid rgba(249, 115, 22, 0.2);">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                        ${formatted}${qtyStr}
                                    </span>
                                    <div class="custom-tooltip-content" style="border-top: 3px solid #f97316;">
                                        <div class="tooltip-header" style="color: #fdba74;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg> EXPIRING SOON</div>
                                        <div class="tooltip-body">
                                            <div>Date: <strong>${formatted}</strong></div>
                                            <div>Quantity: <strong>${parseFloat(row.expiring_qty || 0)} ${unitStr}</strong></div>
                                            <div style="color: #f97316; font-weight: 600; margin-top: 4px;">Time left: ${diffDays} Days</div>
                                        </div>
                                    </div>
                                </div>`;
                    }
                    
                    return `<div class="custom-tooltip">
                                <span style="color: var(--text-muted); font-size: 13px;">${formatted}${qtyStr}</span>
                                <div class="custom-tooltip-content" style="border-top: 3px solid #10b981;">
                                    <div class="tooltip-header" style="color: #6ee7b7;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Good Condition</div>
                                    <div class="tooltip-body">
                                        <div>Date: <strong>${formatted}</strong></div>
                                        <div>Quantity: <strong>${parseFloat(row.expiring_qty || 0)} ${unitStr}</strong></div>
                                    </div>
                                </div>
                            </div>`;
                }
            },
            {
                data: null,
                render: function(data, type, row) {
                    return `<button class="btn-delete" style="background:#f59e0b; color:white; border:none;" onclick="openManualConsumeModal(${row.id})">Consume / Expire</button>
                            <button class="btn-delete" style="background:#0ea5e9; color:white; border:none;" onclick="viewExpHistory(${row.id}, '${row.name.replace(/'/g, "\\'")}')">Exp History</button>
                            <button class="btn-delete" style="background:#8b5cf6; color:white; border:none;" onclick="viewHistory(${row.id}, '${row.name.replace(/'/g, "\\'")}')">History</button>
                            <button class="btn-delete" style="background:var(--primary-grad); color:white; border:none;" onclick="editInventoryItem(${row.id})">Edit</button>
                            <button class="btn-delete" onclick="deleteInventoryItem(${row.id})">Delete</button>`;
                }
            }
        ]
    });
    populateItemSelect();
}

function populateItemSelect(cb) {
    $.get('/admin/inventory/items/list', function(res) {
        let r = typeof res === 'string' ? JSON.parse(res) : res;
        window.inventoryItemsList = r.data || []; // Store for dynamic rows
        if (typeof cb === 'function') cb(window.inventoryItemsList);
    });
}

function buildStockItemOptions(selectedVal) {
    let options = '<option value="">Select Item</option>';
    options += '<option value="__add_new__" style="font-weight: 700; color: #6366f1;">+ Add New Item...</option>';
    (window.inventoryItemsList || []).forEach(function(item) {
        const safeName = $('<div>').text(item.name).html();
        const safeUnit = $('<div>').text(item.unit || '').html();
        const sel = (selectedVal !== undefined && String(selectedVal) === String(item.id)) ? ' selected' : '';
        options += `<option value="${item.id}" data-unit="${safeUnit}"${sel}>${safeName}${safeUnit ? ' (' + safeUnit + ')' : ''}</option>`;
    });
    return options;
}

function refreshStockItemSelects(autoSelectItemId) {
    $('#stock_items_container .stock-item-select').each(function() {
        const $sel = $(this);
        let curVal = $sel.val();
        if (window._pendingStockSelect && this === window._pendingStockSelect && autoSelectItemId) {
            curVal = String(autoSelectItemId);
        } else if (curVal === '__add_new__') {
            curVal = '';
        }
        $sel.html(buildStockItemOptions(curVal));
    });
    if (autoSelectItemId && !window._pendingStockSelect && $('#stockModal').is(':visible')) {
        const $empty = $('#stock_items_container .stock-item-select').filter(function() { return !$(this).val(); }).first();
        if ($empty.length) {
            $empty.val(String(autoSelectItemId));
        } else {
            addStockItemRow(autoSelectItemId);
        }
    }
    window._pendingStockSelect = null;
}

function openQuickNewItemFromStock(selectEl) {
    window._pendingStockSelect = selectEl || null;
    if (typeof loadInventoryMeta === 'function') loadInventoryMeta();
    $('#inventoryForm')[0].reset();
    $('#inv_id').val('');
    $('#inventoryModalTitle').html('<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg> Add Inventory Item');
    $('#inventoryModal').css('display', 'flex').hide().fadeIn();
}

function handleStockItemSelectChange(selectEl) {
    if (selectEl && selectEl.value === '__add_new__') {
        selectEl.value = '';
        openQuickNewItemFromStock(selectEl);
    }
}

function addStockItemRow(preselectId) {
    if (!window.inventoryItemsList) {
        populateItemSelect(function() { addStockItemRow(preselectId); });
        return;
    }
    
    let options = buildStockItemOptions(preselectId);

    let rowHtml = `
        <div class="stock-item-row" style="display: grid; grid-template-columns: 2fr 1fr 1.5fr 1.5fr 40px; gap: 15px; margin-bottom: 15px; align-items: end; background: white; padding: 15px; border-radius: 8px; border: 1px solid var(--card-border); box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Item <span style="color: #ef4444;">*</span></label>
                <select name="inventory_item_id[]" class="form-input stock-item-select" style="cursor: pointer;" onchange="handleStockItemSelectChange(this)" required>
                    ${options}
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Qty <span style="color: #ef4444;">*</span></label>
                <input type="number" step="0.001" name="quantity[]" class="form-input" placeholder="0" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Total Batch Cost <span style="color: #ef4444;">*</span></label>
                <input type="number" step="0.001" name="unit_price[]" class="form-input" placeholder="0.00" required>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Expiry Date (Opt)</label>
                <input type="date" name="expiry_date[]" class="form-input" style="height: auto; padding: 8px 12px;">
            </div>
            <button type="button" class="btn-delete" style="height: 38px; width: 38px; padding: 0; display: flex; align-items: center; justify-content: center; margin: 0; border-radius: 8px;" onclick="$(this).closest('.stock-item-row').remove();">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
    `;
    $('#stock_items_container').append(rowHtml);
}

function fetchSuppliersForSelect() {
    $.get('/admin/suppliers/list', function(res) {
        let r = typeof res === 'string' ? JSON.parse(res) : res;
        let options = '<option value="">-- No Supplier --</option>';
        r.data.forEach(function(s) {
            options += `<option value="${s.id}">${s.name}</option>`;
        });
        $('#stock_supplier_id').html(options);
    });
}

$('#inventoryForm').on('submit', function(e) {
    e.preventDefault();
    $.post('/admin/inventory/items', $(this).serialize(), function(res) {
        if(typeof Ladda !== 'undefined') Ladda.stopAll();
        let response = typeof res === 'string' ? JSON.parse(res) : res;
        if (response.status === 'success') {
            $('#inventoryModal').fadeOut();
            loadInventory();
            const newItemId = response.item ? response.item.id : null;
            populateItemSelect(function() {
                refreshStockItemSelects(newItemId);
            });
            $('#inventoryForm')[0].reset();
            $('#inv_id').val('');
            
            Swal.fire({
                icon: 'success',
                title: 'Saved',
                text: 'Item saved successfully',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        } else {
            alert(response.message);
        }
    });
});

$('#stockForm').on('submit', function(e) {
    e.preventDefault();
    if ($('#stock_items_container .stock-item-row').length === 0) {
        Swal.fire({ icon: 'warning', title: 'No items', text: 'Please add at least one item to stock.' });
        return;
    }
    
    $.post('/admin/inventory/stock/add', $(this).serialize(), function(res) {
        if(typeof Ladda !== 'undefined') Ladda.stopAll();
        let response = typeof res === 'string' ? JSON.parse(res) : res;
        if (response.status === 'success') {
            $('#stockModal').fadeOut();
            loadInventory();
            $('#stockForm')[0].reset();
            $('#stock_items_container').empty();
            
            Swal.fire({
                icon: 'success',
                title: 'Stock Added',
                text: 'Stock registered successfully',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        } else {
            alert(response.message);
        }
    });
});



function renderInventoryMeta(units, categories) {
    const curUnit = $('#inv_unit').val();
    const curCat = $('#inv_category').val();

    let unitOpts = '';
    (units || []).forEach(u => {
        const safe = $('<div>').text(u).html();
        unitOpts += `<option value="${safe}">${safe}</option>`;
    });
    if (unitOpts) $('#inv_unit').html(unitOpts);
    if (curUnit && $('#inv_unit option[value="' + curUnit.replace(/"/g, '\\"') + '"]').length) {
        $('#inv_unit').val(curUnit);
    }

    let catOpts = '<option value="">-- No Category (Optional) --</option>';
    (categories || []).forEach(c => {
        const safe = $('<div>').text(c).html();
        catOpts += `<option value="${safe}">${safe}</option>`;
    });
    $('#inv_category').html(catOpts);
    if (curCat && $('#inv_category option[value="' + curCat.replace(/"/g, '\\"') + '"]').length) {
        $('#inv_category').val(curCat);
    }

    if ($('#settings-custom-units').length) {
        $('#settings-custom-units').val((units || []).join(', '));
    }
    if ($('#settings-custom-inv-categories').length) {
        $('#settings-custom-inv-categories').val((categories || []).join(', '));
    }

    let unitChips = '';
    (units || []).forEach(u => {
        const safe = $('<div>').text(u).html();
        const jsSafe = u.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        unitChips += `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 999px; background: rgba(99, 102, 241, 0.14); color: var(--text-color); font-size: 12.5px; font-weight: 600;">${safe}<button type="button" onclick="deleteInventoryMeta('unit', '${jsSafe}')" style="background: none; border: none; color: #ef4444; cursor: pointer; font-weight: 800; padding: 0 2px; line-height: 1;" title="Remove">&times;</button></span>`;
    });
    $('#inv_units_chip_list').html(unitChips || '<span style="color: var(--text-muted); font-size: 12px;">No units configured.</span>');

    let catChips = '';
    (categories || []).forEach(c => {
        const safe = $('<div>').text(c).html();
        const jsSafe = c.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
        catChips += `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 999px; background: rgba(16, 185, 129, 0.14); color: var(--text-color); font-size: 12.5px; font-weight: 600;">${safe}<button type="button" onclick="deleteInventoryMeta('category', '${jsSafe}')" style="background: none; border: none; color: #ef4444; cursor: pointer; font-weight: 800; padding: 0 2px; line-height: 1;" title="Remove">&times;</button></span>`;
    });
    $('#inv_cats_chip_list').html(catChips || '<span style="color: var(--text-muted); font-size: 12px;">No categories yet. Add one above if required.</span>');
}

function loadInventoryMeta(cb) {
    $.get('/admin/inventory/meta', function(res) {
        let data = typeof res === 'string' ? JSON.parse(res) : res;
        if (data.status === 'success') {
            window._invMeta = { units: data.units || [], categories: data.categories || [] };
            renderInventoryMeta(window._invMeta.units, window._invMeta.categories);
            if (typeof cb === 'function') cb(window._invMeta);
        }
    });
}

function openInventoryMetaModal() {
    loadInventoryMeta(function() {
        $('#inventoryMetaModal').css('display', 'flex').hide().fadeIn();
    });
}

function addInventoryMeta(type, nameOverride, selectTargetId) {
    const inputEl = type === 'unit' ? $('#new_meta_unit_input') : $('#new_meta_cat_input');
    const name = (nameOverride !== undefined ? nameOverride : inputEl.val()).trim();
    if (!name) return;
    const url = type === 'unit' ? '/admin/inventory/units/add' : '/admin/inventory/categories/add';
    $.post(url, { name: name }, function(res) {
        let data = typeof res === 'string' ? JSON.parse(res) : res;
        if (data.status === 'success') {
            if (nameOverride === undefined) inputEl.val('');
            const prevUnits = window._invMeta?.units || [];
            const prevCats = window._invMeta?.categories || [];
            window._invMeta = {
                units: data.units || prevUnits,
                categories: data.categories || prevCats
            };
            renderInventoryMeta(window._invMeta.units, window._invMeta.categories);
            if (selectTargetId) {
                $(selectTargetId).val(type === 'unit' ? (data.unit || name) : (data.category || name));
            }
            Swal.fire({ icon: 'success', title: data.message || 'Saved', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to save' });
        }
    });
}

function deleteInventoryMeta(type, name) {
    const url = type === 'unit' ? '/admin/inventory/units/delete' : '/admin/inventory/categories/delete';
    $.post(url, { name: name }, function(res) {
        let data = typeof res === 'string' ? JSON.parse(res) : res;
        if (data.status === 'success') {
            const prevUnits = window._invMeta?.units || [];
            const prevCats = window._invMeta?.categories || [];
            window._invMeta = {
                units: data.units || prevUnits,
                categories: data.categories || prevCats
            };
            renderInventoryMeta(window._invMeta.units, window._invMeta.categories);
        }
    });
}

function quickAddInventoryUnit() {
    Swal.fire({
        title: 'Add New Unit',
        input: 'text',
        inputPlaceholder: 'e.g. Tray, Dozen, Pack',
        showCancelButton: true,
        confirmButtonText: 'Add Unit',
        inputValidator: (v) => !v || !v.trim() ? 'Please enter a unit name' : null
    }).then((result) => {
        if (result.isConfirmed) {
            addInventoryMeta('unit', result.value.trim(), '#inv_unit');
        }
    });
}

function quickAddInventoryCategory() {
    Swal.fire({
        title: 'Add Inventory Category',
        input: 'text',
        inputPlaceholder: 'e.g. Vegetables, Meat, Dairy',
        showCancelButton: true,
        confirmButtonText: 'Add Category',
        inputValidator: (v) => !v || !v.trim() ? 'Please enter a category name' : null
    }).then((result) => {
        if (result.isConfirmed) {
            addInventoryMeta('category', result.value.trim(), '#inv_category');
        }
    });
}

function editInventoryItem(id) {
    let row = inventoryTable.row(function(idx, data) { return data.id == id; }).data();
    if (row) {
        $('#inv_id').val(row.id);
        $('#inv_name').val(row.name);
        if (row.category && $('#inv_category option').filter(function(){ return $(this).val() === row.category; }).length === 0) {
            $('#inv_category').append($('<option>', { value: row.category, text: row.category }));
        }
        $('#inv_category').val(row.category || '');
        if (row.unit && $('#inv_unit option').filter(function(){ return $(this).val() === row.unit; }).length === 0) {
            $('#inv_unit').append($('<option>', { value: row.unit, text: row.unit }));
        }
        $('#inv_unit').val(row.unit);
        $('#inv_buy').val(row.buying_price_per_unit);
        $('#inv_sell').val(row.selling_price);
        $('#inv_min_stock').val(row.min_stock_level || 0);
        $('#inventoryModalTitle').text('Edit Inventory Item');
        $('#inventoryModal').css('display', 'flex').hide().fadeIn();
    }
}

function deleteInventoryItem(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this item?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post('/admin/inventory/items/delete/' + id, function(res) {
                loadInventory();
                Swal.fire('Deleted!', 'The item has been deleted.', 'success');
            });
        }
    });
}



$('#importItemsForm').on('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = $(this).find('button[type="submit"]');
    let originalText = btn.text();
    btn.text('Importing...').prop('disabled', true);
    
    $.ajax({
        url: '/admin/inventory/items/import',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            let response = typeof res === 'string' ? JSON.parse(res) : res;
            btn.text(originalText).prop('disabled', false);
            if (response.status === 'success') {
                $('#importItemsModal').fadeOut();
                $('#importItemsForm')[0].reset();
                loadInventory();
                Swal.fire({ icon: 'success', title: 'Import Complete', text: response.message });
            } else {
                Swal.fire({ icon: 'error', title: 'Import Failed', text: response.message });
            }
        },
        error: function() {
            btn.text(originalText).prop('disabled', false);
            Swal.fire({ icon: 'error', title: 'Import Failed', text: 'Server error occurred' });
        }
    });
});

$('#importStockForm').on('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = $(this).find('button[type="submit"]');
    let originalText = btn.text();
    btn.text('Importing...').prop('disabled', true);
    
    $.ajax({
        url: '/admin/inventory/stock/import',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            let response = typeof res === 'string' ? JSON.parse(res) : res;
            btn.text(originalText).prop('disabled', false);
            if (response.status === 'success') {
                $('#importStockModal').fadeOut();
                $('#importStockForm')[0].reset();
                loadInventory();
                Swal.fire({ icon: 'success', title: 'Import Complete', text: response.message });
            } else {
                Swal.fire({ icon: 'error', title: 'Import Failed', text: response.message });
            }
        },
        error: function() {
            btn.text(originalText).prop('disabled', false);
            Swal.fire({ icon: 'error', title: 'Import Failed', text: 'Server error occurred' });
        }
    });
});

let historyTable;
let currentHistoryItemId = null;

function viewHistory(id, name) {
    currentHistoryItemId = id;
    $('#historyItemName').text(name);
    $('#historyStartDate').val('');
    $('#historyEndDate').val('');
    $('#historyOpeningStock').text('-');
    $('#historyClosingStock').text('-');

    if ($.fn.DataTable.isDataTable('#historyTable')) {
        $('#historyTable').DataTable().destroy();
    }
    historyTable = $('#historyTable').DataTable({
        ajax: {
            url: '/admin/inventory/transactions/' + id,
            data: function(d) {
                d.start_date = $('#historyStartDate').val();
                d.end_date = $('#historyEndDate').val();
            },
            dataSrc: function(json) {
                $('#historyOpeningStock').text(json.opening_stock !== undefined ? json.opening_stock : '-');
                $('#historyClosingStock').text(json.closing_stock !== undefined ? json.closing_stock : '-');
                return json.data;
            }
        },
        order: [[0, 'desc']],
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        columns: [
            { 
                data: 'created_at',
                render: function(data) {
                    if(!data) return '-';
                    return new Date(data).toLocaleString();
                }
            },
            { 
                data: 'transaction_type',
                render: function(data) {
                    let map = {
                        'add_stock': '<span style="color:var(--accent-green); font-weight:600;">+ Purchase</span>',
                        'consume_kot': '<span style="color:var(--accent-red); font-weight:600;">- KOT</span>',
                        'adjustment': '<span style="color:#f59e0b; font-weight:600;">Adjustment</span>',
                        'damage': '<span style="color:#ef4444; font-weight:600;">Damage</span>'
                    };
                    return map[data] || data;
                }
            },
            { 
                data: 'quantity',
                render: function(data) {
                    return `<strong style="color:${data > 0 ? 'var(--accent-green)' : 'var(--accent-red)'}">${data > 0 ? '+'+data : data}</strong>`;
                }
            },
            { 
                data: 'unit_price',
                render: function(data) {
                    return data ? parseFloat(data).toFixed(window.PRICE_DECIMALS || 3) : '-';
                }
            },
            {
                data: 'expiry_date',
                render: function(data) {
                    if(!data) return '-';
                    // Format date as dd-mm-yyyy
                    let parts = data.split('-');
                    let formatted = parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : data;
                    return `<span style="font-size: 13px;">${formatted}</span>`;
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return row.supplier_name || row.chef_name || '-';
                }
            },
            { data: 'notes', defaultContent: '-' }
        ]
    });
    $('#historyModal').css('display', 'flex').hide().fadeIn();
}

function reloadHistoryTable() {
    if (historyTable) {
        historyTable.ajax.reload();
    }
}

let expHistoryTable;
let currentExpHistoryItemId = null;

function viewExpHistory(id, name) {
    currentExpHistoryItemId = id;
    $('#expHistoryItemName').text(name);
    
    // Set default date range to last 10 days
    let today = new Date();
    let tenDaysAgo = new Date();
    tenDaysAgo.setDate(today.getDate() - 10);
    
    let formatLocalYMD = (d) => {
        let year = d.getFullYear();
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };

    $('#expHistoryStartDate').val(formatLocalYMD(tenDaysAgo));
    $('#expHistoryEndDate').val(formatLocalYMD(today));
    
    if ($.fn.DataTable.isDataTable('#expHistoryTable')) {
        $('#expHistoryTable').DataTable().destroy();
    }
    
    expHistoryTable = $('#expHistoryTable').DataTable({
        ajax: {
            url: '/admin/inventory/exp-history/' + id,
            data: function(d) {
                d.start_date = $('#expHistoryStartDate').val();
                d.end_date = $('#expHistoryEndDate').val();
            },
            dataSrc: 'data'
        },
        order: [[3, 'asc']], // order by expiry date ascending
        pageLength: 5,
        lengthMenu: [5, 10, 25],
        columns: [
            { 
                data: 'created_at',
                render: function(data) {
                    if(!data) return '-';
                    return new Date(data).toLocaleString();
                }
            },
            { data: 'supplier_name', defaultContent: '-' },
            { 
                data: 'quantity',
                render: function(data) {
                    return `<strong style="color:var(--accent-green)">+${data}</strong>`;
                }
            },
            { 
                data: 'expiry_date',
                render: function(data) {
                    if(!data) return '-';
                    let parts = data.split('-');
                    let formatted = parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : data;
                    return `<span style="font-weight: 600;">${formatted}</span>`;
                }
            },
            {
                data: 'expiry_date',
                render: function(data) {
                    if (!data) return '-';
                    let expDate = new Date(data);
                    let today = new Date();
                    today.setHours(0,0,0,0);
                    let diffTime = expDate - today;
                    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    if (diffDays < 0) {
                        return `<span style="color: #ef4444; font-weight: bold;">Expired (${Math.abs(diffDays)} days ago)</span>`;
                    } else if (diffDays === 0) {
                        return `<span style="color: #ef4444; font-weight: bold;">Expires Today</span>`;
                    } else if (diffDays <= 7) {
                        return `<span style="color: #f97316; font-weight: bold;">${diffDays} Days</span>`;
                    } else {
                        return `<span style="color: var(--accent-green); font-weight: 600;">${diffDays} Days</span>`;
                    }
                }
            },
            { data: 'notes', defaultContent: '-' },
            {
                data: null,
                render: function(data, type, row) {
                    let qty = parseFloat(row.quantity);
                    let expDate = row.expiry_date || '';
                    return `<button class="btn-delete" style="background:#ef4444; color:white; border:none; padding: 4px 10px; font-size: 12px;" onclick="moveToDamage(${row.inventory_item_id}, ${qty}, '${expDate}')">Move to Damage</button>`;
                }
            }
        ]
    });
    $('#expHistoryModal').css('display', 'flex').hide().fadeIn();
}

function reloadExpHistoryTable() {
    if (expHistoryTable) {
        expHistoryTable.ajax.reload();
    }
}

function resetExpHistoryDates() {
    let today = new Date();
    let tenDaysAgo = new Date();
    tenDaysAgo.setDate(today.getDate() - 10);
    
    let formatLocalYMD = (d) => {
        let year = d.getFullYear();
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };

    $('#expHistoryStartDate').val(formatLocalYMD(tenDaysAgo));
    $('#expHistoryEndDate').val(formatLocalYMD(today));
    reloadExpHistoryTable();
}

function clearExpHistoryDates() {
    $('#expHistoryStartDate').val('');
    $('#expHistoryEndDate').val('');
    reloadExpHistoryTable();
}

function moveToDamage(itemId, maxQty, expiryDate) {
    Swal.fire({
        title: 'Move to Damage',
        html: `
            <div style="text-align: left; margin-top: 10px;">
                <label style="font-size: 13px; font-weight: bold; display: block; margin-bottom: 5px;">Quantity to mark as damaged/wasted (Max: ${maxQty})</label>
                <input type="number" id="damageQty" class="swal2-input" placeholder="Quantity" max="${maxQty}" step="0.001" style="width: 100%; margin: 0 0 15px 0;">
                
                <label style="font-size: 13px; font-weight: bold; display: block; margin-bottom: 5px;">Reason</label>
                <input type="text" id="damageReason" class="swal2-input" placeholder="e.g. Expired, Spoiled, Broken" style="width: 100%; margin: 0;">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Confirm Damage',
        confirmButtonColor: '#ef4444',
        preConfirm: () => {
            const qty = document.getElementById('damageQty').value;
            const reason = document.getElementById('damageReason').value;
            if (!qty || parseFloat(qty) <= 0 || parseFloat(qty) > maxQty) {
                Swal.showValidationMessage('Please enter a valid quantity up to ' + maxQty);
            }
            if (!reason.trim()) {
                Swal.showValidationMessage('Please provide a reason');
            }
            return { qty: parseFloat(qty), reason: reason.trim() }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            let LaddaBtn = typeof Ladda !== 'undefined' ? Ladda.create(document.querySelector('.swal2-confirm')) : null;
            if(LaddaBtn) LaddaBtn.start();
            
            $.post('/admin/inventory/damage', {
                item_id: itemId,
                quantity: result.value.qty,
                reason: result.value.reason,
                expiry_date: expiryDate
            }, function(res) {
                if(LaddaBtn) LaddaBtn.stop();
                let response = typeof res === 'string' ? JSON.parse(res) : res;
                if (response.status === 'success') {
                    Swal.fire('Success', response.message, 'success');
                    if (expHistoryTable) expHistoryTable.ajax.reload();
                    if (inventoryTable) inventoryTable.ajax.reload();
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }).fail(function() {
                if(LaddaBtn) LaddaBtn.stop();
                Swal.fire('Error', 'Server communication failed', 'error');
            });
        }
    });
}

let damageReportTable;
function reloadDamageReportTable() {
    if ($.fn.DataTable.isDataTable('#damageReportTable')) {
        $('#damageReportTable').DataTable().destroy();
    }
    
    let start = $('#damageStartDate').val();
    let end = $('#damageEndDate').val();
    let url = '/admin/inventory/damage/report';
    if(start || end) {
        url += `?start_date=${start}&end_date=${end}`;
    }

    damageReportTable = $('#damageReportTable').DataTable({
        ajax: url,
        columns: [
            { 
                data: 'item_name',
                render: function(data) { return `<span style="font-weight: 600;">${data}</span>`; }
            },
            { data: 'unit' },
            { 
                data: 'buying_price_per_unit',
                render: function(data) { return `<div style="text-align: right;">${parseFloat(data||0).toFixed(3)}</div>`; }
            },
            { 
                data: 'total_damaged_qty',
                render: function(data) { return `<div style="text-align: right; color: #ef4444; font-weight: 600;">${parseFloat(data||0).toFixed(3)}</div>`; }
            },
            { 
                data: 'total_value',
                render: function(data) { return `<div style="text-align: right; color: #ef4444; font-weight: 600;">${parseFloat(data||0).toFixed(3)}</div>`; }
            }
        ],
        order: [[4, 'desc']], // Order by Total Value descending
        pageLength: 10,
        footerCallback: function (row, data, start, end, display) {
            let api = this.api();
            let total = api.data().reduce(function (a, b) {
                return a + parseFloat(b.total_value || 0);
            }, 0);
            
            $(api.column(4).footer()).html(
                total.toFixed(3)
            );
        }
    });
}

function openDamageReportModal() {
    let today = new Date().toISOString().split('T')[0];
    if (!$('#damageStartDate').val()) {
        $('#damageStartDate').val(today);
    }
    if (!$('#damageEndDate').val()) {
        $('#damageEndDate').val(today);
    }
    $('#damageReportModal').css('display', 'flex').hide().fadeIn();
    reloadDamageReportTable();
}

function openManualConsumeModal(preselectItemId) {
    const items = window.inventoryItemsList || [];
    if (!items.length) {
        populateItemSelect(function() { openManualConsumeModal(preselectItemId); });
        return;
    }
    let optionsHtml = '<option value="">-- Select Inventory Item --</option>';
    items.forEach(it => {
        const safeName = $('<div>').text(it.name).html();
        const safeUnit = $('<div>').text(it.unit || '').html();
        const stk = parseFloat(it.current_stock || 0);
        const sel = (preselectItemId && String(preselectItemId) === String(it.id)) ? ' selected' : '';
        optionsHtml += `<option value="${it.id}" data-stock="${stk}" data-unit="${safeUnit}"${sel}>${safeName} (Stock: ${stk} ${safeUnit})</option>`;
    });

    Swal.fire({
        title: 'Manual Consumption / Expire Entry',
        html: `
            <div style="text-align:left; display:flex; flex-direction:column; gap:12px;">
                <div>
                    <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Inventory Item *</label>
                    <select id="mc-item-id" class="swal2-select" style="width:100%; margin:0;">${optionsHtml}</select>
                </div>
                <div>
                    <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Entry Type *</label>
                    <select id="mc-entry-type" class="swal2-select" style="width:100%; margin:0;">
                        <option value="consumption">Manual Consumption Entry (Stock Out)</option>
                        <option value="expired">Expire / Waste Entry (Moves to Damage Report)</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Quantity to Reduce * <span id="mc-avail-lbl" style="color:#10b981;"></span></label>
                    <input type="number" id="mc-qty" class="swal2-input" step="any" min="0.001" placeholder="e.g. 6" style="width:100%; margin:0;">
                </div>
                <div>
                    <label style="font-size:12px; font-weight:700; display:block; margin-bottom:4px;">Notes / Reason</label>
                    <input type="text" id="mc-reason" class="swal2-input" placeholder="e.g. Kitchen usage, Expired batch, Spoiled" style="width:100%; margin:0;">
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Reduce Stock',
        confirmButtonColor: '#f59e0b',
        didOpen: () => {
            const selEl = document.getElementById('mc-item-id');
            const lblEl = document.getElementById('mc-avail-lbl');
            const updateLbl = () => {
                const opt = selEl.options[selEl.selectedIndex];
                if (opt && opt.value) {
                    lblEl.textContent = `(Available: ${opt.dataset.stock} ${opt.dataset.unit})`;
                } else {
                    lblEl.textContent = '';
                }
            };
            selEl.addEventListener('change', updateLbl);
            updateLbl();
        },
        preConfirm: () => {
            const itemId = document.getElementById('mc-item-id').value;
            const entryType = document.getElementById('mc-entry-type').value;
            const qty = parseFloat(document.getElementById('mc-qty').value || 0);
            const reason = document.getElementById('mc-reason').value.trim();
            const opt = document.getElementById('mc-item-id').options[document.getElementById('mc-item-id').selectedIndex];
            const maxStk = opt && opt.value ? parseFloat(opt.dataset.stock || 0) : 0;
            if (!itemId) {
                Swal.showValidationMessage('Please select an inventory item.');
                return false;
            }
            if (qty <= 0) {
                Swal.showValidationMessage('Please enter a quantity greater than 0.');
                return false;
            }
            if (qty > maxStk) {
                Swal.showValidationMessage(`Quantity (${qty}) exceeds available stock (${maxStk}).`);
                return false;
            }
            return { item_id: itemId, entry_type: entryType, quantity: qty, reason };
        }
    }).then(res => {
        if (!res.isConfirmed) return;
        $.post('/admin/inventory/consume', res.value, function(resp) {
            let r = typeof resp === 'string' ? JSON.parse(resp) : resp;
            if (r.status === 'success') {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: r.message, showConfirmButton: false, timer: 2500 });
                if (inventoryTable) inventoryTable.ajax.reload(null, false);
                populateItemSelect();
            } else {
                Swal.fire('Error', r.message || 'Could not reduce stock', 'error');
            }
        });
    });
}

window.consumptionReportRows = [];
function openConsumptionReportModal() {
    let today = new Date().toISOString().split('T')[0];
    if (!$('#consStartDate').val()) $('#consStartDate').val(today);
    if (!$('#consEndDate').val()) $('#consEndDate').val(today);
    $('#consumptionReportModal').css('display', 'flex').hide().fadeIn();
    reloadConsumptionReportTable();
}

function getConsTypeLabel(t) {
    const map = {
        'add_stock': '+ Purchase',
        'consume_kot': '- KOT',
        'adjustment': 'Manual Consumption',
        'damage': 'Expire / Damage'
    };
    return map[t] || t;
}

function reloadConsumptionReportTable() {
    const start = $('#consStartDate').val();
    const end = $('#consEndDate').val();
    const type = $('#consTypeFilter').val() || 'manual_all';
    $.get('/admin/inventory/consumption/report', { start_date: start, end_date: end, type: type }, function(res) {
        const r = typeof res === 'string' ? JSON.parse(res) : res;
        const rows = r.data || [];
        window.consumptionReportRows = rows;
        const tbody = document.getElementById('consumptionReportBody');
        let totalVal = 0;
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:24px; color:var(--text-muted);">No records found for selected dates.</td></tr>';
            document.getElementById('consTotalValue').textContent = '0.000';
            return;
        }
        tbody.innerHTML = rows.map(row => {
            const val = parseFloat(row.total_value || 0);
            totalVal += val;
            const qty = parseFloat(row.quantity || 0);
            const dt = row.created_at ? new Date(row.created_at).toLocaleString() : '-';
            const esc = (s) => $('<div>').text(s ?? '').html();
            const typeColor = row.transaction_type === 'add_stock' ? '#10b981' : (row.transaction_type === 'damage' ? '#ef4444' : '#f59e0b');
            return `
                <tr>
                    <td>${esc(dt)}</td>
                    <td style="font-weight:600;">${esc(row.item_name)}</td>
                    <td style="font-weight:700; color:${typeColor};">${esc(getConsTypeLabel(row.transaction_type))}</td>
                    <td style="text-align:right; font-weight:700; color:${qty >= 0 ? '#10b981' : '#ef4444'};">${qty > 0 ? '+' + qty : qty}</td>
                    <td>${esc(row.unit || '')}</td>
                    <td style="text-align:right; font-weight:700;">${val.toFixed(3)}</td>
                    <td>${esc(row.notes || '-')}</td>
                </tr>
            `;
        }).join('');
        document.getElementById('consTotalValue').textContent = totalVal.toFixed(3);
    });
}

function exportConsumptionReportExcel() {
    const rows = window.consumptionReportRows || [];
    if (!rows.length) {
        Swal.fire('No Data', 'No records found to export.', 'warning');
        return;
    }
    const start = $('#consStartDate').val() || '-';
    const end = $('#consEndDate').val() || '-';
    const wsData = [
        ['STOCK CONSUMPTION & MOVEMENT REPORT'],
        ['Period:', start + ' to ' + end],
        ['Generated At:', new Date().toLocaleString()],
        [],
        ['Date & Time', 'Item Name', 'Type', 'Quantity', 'Unit', 'Value', 'Notes']
    ];
    let totalVal = 0;
    rows.forEach(r => {
        const val = parseFloat(r.total_value || 0);
        totalVal += val;
        wsData.push([
            r.created_at ? new Date(r.created_at).toLocaleString() : '-',
            r.item_name || '',
            getConsTypeLabel(r.transaction_type),
            parseFloat(r.quantity || 0),
            r.unit || '',
            val.toFixed(3),
            r.notes || ''
        ]);
    });
    wsData.push([]);
    wsData.push(['TOTAL VALUE', '', '', '', '', totalVal.toFixed(3), rows.length + ' entries']);

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(wsData);
    ws['!cols'] = [{ wch: 22 }, { wch: 24 }, { wch: 20 }, { wch: 12 }, { wch: 10 }, { wch: 14 }, { wch: 30 }];
    XLSX.utils.book_append_sheet(wb, ws, 'Consumption_Report');
    XLSX.writeFile(wb, `Inventory_Consumption_${start}_to_${end}.xlsx`);
}

function printConsumptionReportPDF() {
    const rows = window.consumptionReportRows || [];
    if (!rows.length) {
        Swal.fire('No Data', 'No records found to print.', 'warning');
        return;
    }
    const start = $('#consStartDate').val() || '-';
    const end = $('#consEndDate').val() || '-';
    const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    let totalVal = 0;
    const rowsHtml = rows.map((r, idx) => {
        const val = parseFloat(r.total_value || 0);
        totalVal += val;
        const qty = parseFloat(r.quantity || 0);
        const dt = r.created_at ? new Date(r.created_at).toLocaleString() : '-';
        return `
            <tr>
                <td>${idx + 1}</td>
                <td>${esc(dt)}</td>
                <td><strong>${esc(r.item_name)}</strong></td>
                <td>${esc(getConsTypeLabel(r.transaction_type))}</td>
                <td style="text-align:right;font-weight:700;">${qty > 0 ? '+' + qty : qty} ${esc(r.unit || '')}</td>
                <td style="text-align:right;font-weight:700;">${val.toFixed(3)}</td>
                <td>${esc(r.notes || '-')}</td>
            </tr>
        `;
    }).join('');

    const w = window.open('', '_blank', 'width=1050,height=800');
    if (!w) return;
    w.document.write(`<!DOCTYPE html><html><head><title>Inventory Consumption Report</title><style>
        body{font-family:Arial,sans-serif;padding:24px;color:#111827;font-size:12px;}
        .hdr{display:flex;justify-content:space-between;border-bottom:2px solid #111827;padding-bottom:10px;margin-bottom:16px;}
        .hdr h1{margin:0 0 4px 0;font-size:19px;}
        table{width:100%;border-collapse:collapse;}
        th,td{border:1px solid #e5e7eb;padding:7px 8px;text-align:left;}
        th{background:#f3f4f6;font-size:11px;text-transform:uppercase;}
        @media print{.no-print{display:none;}}
    </style></head><body>
        <div class="hdr">
            <div>
                <h1>Stock Consumption &amp; Movement Report</h1>
                <div><strong>Period:</strong> ${esc(start)} to ${esc(end)}</div>
            </div>
            <div style="text-align:right;">
                <div><strong>Generated:</strong> ${esc(new Date().toLocaleString())}</div>
                <button class="no-print" onclick="window.print()" style="margin-top:6px;padding:6px 14px;background:#2563eb;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700;">Print / Save as PDF</button>
            </div>
        </div>
        <table>
            <thead><tr><th>#</th><th>Date &amp; Time</th><th>Item Name</th><th>Type</th><th style="text-align:right;">Quantity</th><th style="text-align:right;">Value</th><th>Notes</th></tr></thead>
            <tbody>${rowsHtml}</tbody>
            <tfoot><tr><th colspan="5" style="text-align:right;">TOTAL VALUE:</th><th style="text-align:right;">${totalVal.toFixed(3)}</th><th>${rows.length} entries</th></tr></tfoot>
        </table>
        <script>window.onload=function(){window.print();};<\/script>
    </body></html>`);
    w.document.close();
}
</script>
