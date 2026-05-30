/* ==========================================================================
   main.js - Global Interactive Scripts
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function() {

    /* --------------------------------------------------------------------------
       1. GLOBAL LOGIC (Topbar, Sidebar, Notifications)
       -------------------------------------------------------------------------- */
    const notifBtn = document.getElementById('notificationBtn');
    const notifDrop = document.getElementById('notificationDropdown');
    
    if(notifBtn && notifDrop) {
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notifDrop.classList.toggle('hidden');
            
            if (!notifDrop.classList.contains('hidden')) {
                notifDrop.classList.add('animate-fade-in-down');
            } else {
                notifDrop.classList.remove('animate-fade-in-down');
            }
        });
        
        document.addEventListener('click', function(e) {
            if (!notifDrop.contains(e.target) && !notifBtn.contains(e.target)) {
                notifDrop.classList.add('hidden');
            }
        });
    }

    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    
    if(mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('hidden');
        });
    }

    /* --------------------------------------------------------------------------
       2. RECETA / FÓRMULA LOGIC
       -------------------------------------------------------------------------- */
    const recipeTableBody = document.getElementById('productos-body');
    const recipeBtnAdd = document.getElementById('add-row');
    const finalSelect = document.getElementById('producto_final_select');

    if (finalSelect) {
        finalSelect.addEventListener('change', function() {
            if(this.selectedIndex > 0) {
                const unit = this.options[this.selectedIndex].getAttribute('data-unit') || 'UND';
                document.getElementById('final_unit_display').innerText = unit;
            } else {
                document.getElementById('final_unit_display').innerText = 'UND';
            }
        });

        function setupRecipeRow(row) {
            row.querySelector('.product-select').addEventListener('change', function() { 
                const unit = this.options[this.selectedIndex].getAttribute('data-unit') || 'UND';
                row.querySelector('.unit-display').innerText = unit;
            });
            row.querySelector('.remove-row').addEventListener('click', function() {
                if(document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                }
            });
        }

        // Inicializar fila existente
        if(recipeBtnAdd) {
            document.querySelectorAll('.item-row').forEach(setupRecipeRow);

            recipeBtnAdd.addEventListener('click', function() {
                const row = document.querySelector('.item-row').cloneNode(true);
                row.querySelector('select').value = '';
                row.querySelector('input').value = '';
                row.querySelector('.unit-display').innerText = 'UND';
                
                setupRecipeRow(row);
                recipeTableBody.appendChild(row);
            });
        }
    }

    /* --------------------------------------------------------------------------
       3. PRODUCCIÓN LOGIC
       -------------------------------------------------------------------------- */
    const recetaSelect = document.getElementById('receta_select');
    if (recetaSelect) {
        const inputCantidad = document.getElementById('cantidad_producida');
        const unitDisplay = document.getElementById('final_unit_display');
        const previewBody = document.getElementById('ingredients_preview');
        const btnSubmit = document.getElementById('btn_submit');
        
        let baseIngredients = [];
        let baseYield = 1;

        recetaSelect.addEventListener('change', async function() {
            if(this.value) {
                const selectedOption = this.options[this.selectedIndex];
                baseYield = parseFloat(selectedOption.getAttribute('data-yield'));
                unitDisplay.innerText = selectedOption.getAttribute('data-unit');
                
                inputCantidad.disabled = false;
                inputCantidad.value = baseYield;
                btnSubmit.disabled = false;

                try {
                    let baseUrl = window.location.origin + window.location.pathname.split('production')[0];
                    const response = await fetch(baseUrl + 'production/getIngredients/' + this.value);
                    baseIngredients = await response.json();
                    updatePreview();
                } catch (e) {
                    console.error("Error fetching ingredients", e);
                }
            } else {
                inputCantidad.disabled = true;
                inputCantidad.value = '';
                btnSubmit.disabled = true;
                previewBody.innerHTML = '<tr><td colspan="3" class="p-4 text-center text-gray-400 italic">Selecciona una receta.</td></tr>';
            }
        });

        inputCantidad.addEventListener('input', updatePreview);

        function updatePreview() {
            if(!baseIngredients.length) return;
            
            let desiredQty = parseFloat(inputCantidad.value) || 0;
            let factor = desiredQty / baseYield;

            let html = '';
            baseIngredients.forEach(ing => {
                let cantBase = parseFloat(ing.cantidad);
                let total = cantBase * factor;
                
                html += `
                    <tr class="hover:bg-white transition">
                        <td class="py-2 font-medium text-gray-800">${ing.insumo_nombre}</td>
                        <td class="py-2 text-right text-gray-500">${cantBase.toFixed(2)} ${ing.abreviatura}</td>
                        <td class="py-2 text-right font-bold text-red-600">- ${total.toFixed(2)} ${ing.abreviatura}</td>
                    </tr>
                `;
            });
            
            previewBody.innerHTML = html;
        }
    }

    /* --------------------------------------------------------------------------
       4. COMPRAS E INGRESO DE STOCK LOGIC
       -------------------------------------------------------------------------- */
    const purchaseTableBody = document.getElementById('productos-body');
    const purchaseBtnAdd = document.getElementById('add-row');
    const granTotal = document.getElementById('gran-total');

    if (purchaseTableBody && granTotal) {
        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const qtyInput = row.querySelector('.qty-input');
                const priceInput = row.querySelector('.price-input');
                if (qtyInput && priceInput) {
                    const qty = parseFloat(qtyInput.value) || 0;
                    const price = parseFloat(priceInput.value) || 0;
                    const subtotal = qty * price;
                    row.querySelector('.subtotal-display').value = '$' + subtotal.toFixed(2);
                    total += subtotal;
                }
            });
            document.getElementById('gran-total').innerText = '$' + total.toFixed(2);
            const totalInput = document.getElementById('total-input');
            if (totalInput) totalInput.value = total.toFixed(2);
        }

        function setupPurchaseRow(row) {
            const productSelect = row.querySelector('.product-select');
            if(productSelect) {
                productSelect.addEventListener('change', function() { 
                    const unit = this.options[this.selectedIndex].getAttribute('data-unit') || 'UND';
                    row.querySelector('.unit-display').innerText = unit;
                });
            }
            const qtyInput = row.querySelector('.qty-input');
            if(qtyInput) qtyInput.addEventListener('input', calculateTotal);
            
            const priceInput = row.querySelector('.price-input');
            if(priceInput) priceInput.addEventListener('input', calculateTotal);
            
            const removeRowBtn = row.querySelector('.remove-row');
            if (removeRowBtn) {
                removeRowBtn.addEventListener('click', function() {
                    if(document.querySelectorAll('.item-row').length > 1) {
                        row.remove();
                        calculateTotal();
                    }
                });
            }
        }

        document.querySelectorAll('.item-row').forEach(setupPurchaseRow);

        if(purchaseBtnAdd) {
            purchaseBtnAdd.addEventListener('click', function() {
                const row = document.querySelector('.item-row').cloneNode(true);
                row.querySelector('select').value = '';
                row.querySelectorAll('input').forEach(input => {
                    if(input.type !== 'hidden') input.value = '';
                });
                const subDisplay = row.querySelector('.subtotal-display');
                if(subDisplay) subDisplay.value = '$0.00';
                
                const unitDisp = row.querySelector('.unit-display');
                if(unitDisp) unitDisp.innerText = 'UND';
                
                setupPurchaseRow(row);
                purchaseTableBody.appendChild(row);
            });
        }
    }

    /* --------------------------------------------------------------------------
       5. PEDIDOS INTERNOS LOGIC
       -------------------------------------------------------------------------- */
    const orderTableBody = document.getElementById('productos-body');
    const orderBtnAdd = document.getElementById('add-row');

    if (orderTableBody && orderBtnAdd && !granTotal && !finalSelect) {
        function updateOrderUnitDisplay(select) {
            const option = select.options[select.selectedIndex];
            const unit = option.getAttribute('data-unit') || 'UND';
            const row = select.closest('tr');
            row.querySelector('.unit-display').innerText = unit;
        }

        document.querySelectorAll('.product-select').forEach(select => {
            select.addEventListener('change', function() { updateOrderUnitDisplay(this); });
        });

        orderBtnAdd.addEventListener('click', function() {
            const row = document.querySelector('.item-row').cloneNode(true);
            row.querySelector('select').value = '';
            row.querySelector('input').value = '';
            row.querySelector('.unit-display').innerText = 'UND';
            
            row.querySelector('.product-select').addEventListener('change', function() { updateOrderUnitDisplay(this); });
            
            row.querySelector('.remove-row').addEventListener('click', function() {
                if(document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                }
            });
            
            orderTableBody.appendChild(row);
        });

        const firstRemoveBtn = document.querySelector('.remove-row');
        if(firstRemoveBtn) {
            firstRemoveBtn.addEventListener('click', function() {
                if(document.querySelectorAll('.item-row').length > 1) {
                    this.closest('tr').remove();
                }
            });
        }
    }

    /* --------------------------------------------------------------------------
       6. AJUSTES / MERMAS LOGIC
       -------------------------------------------------------------------------- */
    const adjustmentProdSelect = document.getElementById('producto_id');
    const tipoSelect = document.getElementById('tipo_movimiento');
    
    if (adjustmentProdSelect && tipoSelect) {
        const adjUnitDisplay = document.getElementById('unit_display');
        const tipoHelp = document.getElementById('tipo_help');

        adjustmentProdSelect.addEventListener('change', function() {
            if(this.value) {
                adjUnitDisplay.innerText = this.options[this.selectedIndex].getAttribute('data-unit');
            } else {
                adjUnitDisplay.innerText = 'UND';
            }
        });

        tipoSelect.addEventListener('change', function() {
            if(this.value === 'ajuste_positivo') {
                tipoHelp.innerText = "Suma stock (Se encontró más mercancía de la registrada).";
                tipoHelp.className = "text-xs font-semibold text-blue-600 mt-1";
            } else if(this.value === 'ajuste_negativo') {
                tipoHelp.innerText = "Resta stock (Falta mercancía por error de conteo).";
                tipoHelp.className = "text-xs font-semibold text-orange-600 mt-1";
            } else if(this.value === 'merma') {
                tipoHelp.innerText = "Resta stock (Mercancía vencida, rota o en mal estado).";
                tipoHelp.className = "text-xs font-semibold text-red-600 mt-1";
            } else {
                tipoHelp.innerText = "Define si esto sumará o restará stock.";
                tipoHelp.className = "text-xs text-gray-500 mt-1";
            }
        });
    }

});
