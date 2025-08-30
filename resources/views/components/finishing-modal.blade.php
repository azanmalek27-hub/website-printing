<!-- Finishing Options Modal -->
<div id="finishing_modal" class="modal fade" role="dialog" style="display: none;">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Choose Finishing</h4>
            </div>
            <div class="modal-body">
                <hr>
                <div id="modal_finishing">
                    <ul class="sy_product_type_list finishing_100">
                        <!-- Finishing options will be dynamically loaded here -->
                    </ul>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.sy_product_type_list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.sy_product_type_list li {
    display: block;
    flex: 0 0 calc(33.333% - 10px);
    text-align: center;
    min-width: 150px;
}

.sy_product_type_list li a {
    display: block;
    text-decoration: none;
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s ease;
    background: #fff;
}

.sy_product_type_list li a:hover {
    border-color: #007bff;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,123,255,0.2);
}

.img-finishing {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 10px;
}

.img-finishing-info {
    width: 100%;
    height: 80px;
    object-fit: cover;
    border-radius: 4px;
    margin-top: 5px;
    border: 1px solid #eee;
}

.finishing_100 {
    max-height: 400px;
    overflow-y: auto;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sy_product_type_list li {
        flex: 0 0 calc(50% - 10px);
    }
}

@media (max-width: 480px) {
    .sy_product_type_list li {
        flex: 0 0 100%;
    }
}
</style>

<script>
function loadFinishingOptions(productId = null, materialId = null) {
    const finishingList = document.querySelector('#modal_finishing .sy_product_type_list');
    
    // Show loading state
    finishingList.innerHTML = '<li><div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading finishing options...</div></li>';
    
    // Build API URL
    let apiUrl = '/api/finishing-options';
    const params = new URLSearchParams();
    if (productId) params.append('product_id', productId);
    if (materialId) params.append('material_id', materialId);
    if (params.toString()) {
        apiUrl += '?' + params.toString();
    }
    
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                finishingList.innerHTML = '';
                
                data.data.forEach(finishing => {
                    const listItem = document.createElement('li');
                    listItem.className = `finli_${finishing.id}`;
                    listItem.style.display = 'block';
                    
                    // Build tooltip content
                    let tooltipContent = '';
                    if (finishing.image_url) {
                        tooltipContent += `<img src="${finishing.image_url}">`;
                    }
                    if (finishing.info_image_url) {
                        tooltipContent += `<img src="${finishing.info_image_url}">`;
                    }
                    
                    listItem.innerHTML = `
                        <a href="javascript:void(0)" onclick="selectFinishing(${finishing.id}, '${finishing.name}', ${finishing.price})">
                            ${finishing.image_url ? `
                                <img data-toggle="tooltip" class="img-finishing" 
                                     title="${finishing.name}" 
                                     src="${finishing.image_url}" 
                                     data-original-title="${tooltipContent.replace(/"/g, '&quot;')}">
                            ` : `
                                <div class="img-finishing" style="background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #6c757d; font-size: 12px;">
                                    ${finishing.name}
                                </div>
                            `}
                            ${finishing.info_image_url ? `
                                <img data-toggle="tooltip" class="img-finishing-info" 
                                     title="Info: ${finishing.name}" 
                                     src="${finishing.info_image_url}" 
                                     data-original-title="<img src=&quot;${finishing.info_image_url}&quot;>">
                            ` : ''}
                            ${finishing.price > 0 ? `<label style="margin-top: 5px; font-size: 12px; color: #28a745;">+RM ${finishing.price.toFixed(2)}</label>` : ''}
                        </a>
                    `;
                    
                    finishingList.appendChild(listItem);
                });
                
                // Initialize tooltips
                if (typeof $ !== 'undefined') {
                    $('[data-toggle="tooltip"]').tooltip({
                        html: true,
                        placement: 'top'
                    });
                }
                
            } else {
                finishingList.innerHTML = `
                    <li style="flex: 1;">
                        <div class="text-center text-muted py-4">
                            <i class="fa fa-info-circle fa-2x mb-2"></i><br>
                            No finishing options available for this selection.
                        </div>
                    </li>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading finishing options:', error);
            finishingList.innerHTML = `
                <li style="flex: 1;">
                    <div class="text-center text-danger py-4">
                        <i class="fa fa-exclamation-triangle fa-2x mb-2"></i><br>
                        Error loading finishing options. Please try again.
                    </div>
                </li>
            `;
        });
}

function selectFinishing(finishingId, finishingName, price) {
    // Handle finishing selection
    console.log('Selected finishing:', { id: finishingId, name: finishingName, price: price });
    
    // If using with price calculator, update the selection
    if (typeof window.priceCalculator !== 'undefined') {
        // Find and check the corresponding checkbox in the calculator
        const checkbox = document.querySelector(`input.finishing-option[value="${finishingId}"]`);
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            // Trigger change event to recalculate price
            checkbox.dispatchEvent(new Event('change'));
        }
    }
    
    // You can also emit a custom event for other components to listen to
    const event = new CustomEvent('finishingSelected', {
        detail: { id: finishingId, name: finishingName, price: price }
    });
    document.dispatchEvent(event);
    
    // Close modal
    $('#finishing_modal').modal('hide');
    
    // Optional: Show selection feedback
    showFinishingFeedback(finishingName, price);
}

function showFinishingFeedback(name, price) {
    // Create a temporary notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 12px 20px;
        border-radius: 4px;
        z-index: 9999;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    notification.innerHTML = `
        <i class="fa fa-check-circle mr-2"></i>
        Selected: ${name} ${price > 0 ? `(+RM ${price.toFixed(2)})` : ''}
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

function openFinishingModal(productId = null, materialId = null) {
    loadFinishingOptions(productId, materialId);
    $('#finishing_modal').modal('show');
}

// Function to be called from price calculator or other components
window.openFinishingModal = openFinishingModal;
</script>