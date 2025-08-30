// Test script untuk live page - copy paste dalam browser console di http://localhost:8000/products/inkjet-printing/banner

console.log('🔥 TESTING LIVE PAGE INTEGRATION');

// Test 1: Check if elements exist
const deliveryOptions = document.querySelectorAll('input[name="delivery"]');
console.log(`🚚 Delivery options found: ${deliveryOptions.length}`);

deliveryOptions.forEach((option, index) => {
    console.log(`Option ${index + 1}:`, {
        value: option.value,
        markup: option.getAttribute('data-delivery-markup'),
        name: option.getAttribute('data-delivery-name'),
        checked: option.checked
    });
});

// Test 2: Check Smart Quote elements
const smartQuoteElements = {
    'quote-delivery-name': document.getElementById('quote-delivery-name'),
    'quote-delivery-cost': document.getElementById('quote-delivery-cost'),
    'quote-delivery-row': document.getElementById('quote-delivery-row'),
    'quote-total': document.getElementById('quote-total')
};

console.log('📱 Smart Quote elements:');
Object.entries(smartQuoteElements).forEach(([id, element]) => {
    if (element) {
        console.log(`✅ ${id}: "${element.textContent.trim()}" | Class: ${element.className}`);
    } else {
        console.log(`❌ ${id}: NOT FOUND`);
    }
});

// Test 3: Check if functions exist
const functions = ['updateDeliveryDisplayDirect', 'handleDeliveryChange', 'getMaterialPriceFromData'];
console.log('🔧 Function availability:');
functions.forEach(func => {
    const available = typeof window[func] === 'function';
    console.log(`${available ? '✅' : '❌'} ${func}: ${available ? 'Available' : 'Not found'}`);
});

// Test 4: Manual trigger test
if (typeof updateDeliveryDisplayDirect === 'function' && deliveryOptions.length > 0) {
    console.log('🧪 Testing manual trigger...');
    
    // Test with next-day option
    const nextDay = document.querySelector('input[name="delivery"][value="next-day"]');
    if (nextDay) {
        console.log('🔄 Testing next-day delivery update...');
        nextDay.checked = true;
        updateDeliveryDisplayDirect(nextDay);
        
        setTimeout(() => {
            const deliveryName = document.getElementById('quote-delivery-name')?.textContent || 'Not found';
            const deliveryCost = document.getElementById('quote-delivery-cost')?.textContent || 'Not found';
            const total = document.getElementById('quote-total')?.textContent || 'Not found';
            
            console.log('📊 Results after next-day test:', {
                deliveryName,
                deliveryCost,
                total
            });
        }, 200);
    }
    
    // Test with same-day option
    setTimeout(() => {
        const sameDay = document.querySelector('input[name="delivery"][value="same-day"]');
        if (sameDay) {
            console.log('🔄 Testing same-day delivery update...');
            sameDay.checked = true;
            updateDeliveryDisplayDirect(sameDay);
            
            setTimeout(() => {
                const deliveryName = document.getElementById('quote-delivery-name')?.textContent || 'Not found';
                const deliveryCost = document.getElementById('quote-delivery-cost')?.textContent || 'Not found';
                const total = document.getElementById('quote-total')?.textContent || 'Not found';
                
                console.log('📊 Results after same-day test:', {
                    deliveryName,
                    deliveryCost,
                    total
                });
            }, 200);
        }
    }, 1000);
    
    // Reset to standard
    setTimeout(() => {
        const standard = document.querySelector('input[name="delivery"][value="standard"]');
        if (standard) {
            console.log('🔄 Resetting to standard delivery...');
            standard.checked = true;
            updateDeliveryDisplayDirect(standard);
            
            setTimeout(() => {
                const deliveryName = document.getElementById('quote-delivery-name')?.textContent || 'Not found';
                const deliveryCost = document.getElementById('quote-delivery-cost')?.textContent || 'Not found';
                const total = document.getElementById('quote-total')?.textContent || 'Not found';
                
                console.log('📊 Final results after reset:', {
                    deliveryName,
                    deliveryCost,
                    total
                });
            }, 200);
        }
    }, 2000);
}

// Test 5: Event listener test
setTimeout(() => {
    console.log('🖱️ Testing actual click events...');
    
    const nextDayOption = document.querySelector('input[name="delivery"][value="next-day"]');
    if (nextDayOption) {
        console.log('🖱️ Simulating click on next-day option...');
        nextDayOption.click();
        
        setTimeout(() => {
            console.log('📊 After click - Delivery name:', document.getElementById('quote-delivery-name')?.textContent);
            console.log('📊 After click - Delivery cost:', document.getElementById('quote-delivery-cost')?.textContent);
        }, 300);
    }
}, 3000);

console.log('🔥 LIVE INTEGRATION TEST COMPLETE - Check results above');