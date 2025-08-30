// Ultimate debug script - copy and paste ini ke browser console di http://localhost:8000/products/inkjet-printing/banner

console.log('🔥 ULTIMATE DELIVERY DEBUG START');

// Test 1: Delivery options existence
const deliveryOptions = document.querySelectorAll('input[name="delivery"]');
console.log(`🚚 Found ${deliveryOptions.length} delivery options`);

deliveryOptions.forEach((option, index) => {
    console.log(`Option ${index + 1}:`, {
        value: option.value,
        markup: option.getAttribute('data-delivery-markup'),
        name: option.getAttribute('data-delivery-name'),
        checked: option.checked,
        disabled: option.disabled,
        parentVisible: option.parentElement.offsetWidth > 0
    });
});

// Test 2: Smart Quote elements
const smartElements = {
    'quote-delivery-name': document.getElementById('quote-delivery-name'),
    'quote-delivery-cost': document.getElementById('quote-delivery-cost'),
    'quote-total': document.getElementById('quote-total')
};

console.log('📱 Smart Quote elements check:');
Object.entries(smartElements).forEach(([id, element]) => {
    if (element) {
        console.log(`✅ ${id}: "${element.textContent.trim()}"`);
    } else {
        console.log(`❌ ${id}: NOT FOUND`);
    }
});

// Test 3: Function availability
const functions = ['getDeliveryMarkupFromData', 'updateSmartQuote', 'handleDeliveryChange'];
console.log('🔧 Function availability:');
functions.forEach(func => {
    const available = typeof window[func] === 'function';
    console.log(`${available ? '✅' : '❌'} ${func}: ${available ? 'Available' : 'Not found'}`);
});

// Test 4: Manual click simulation
if (deliveryOptions.length > 0) {
    console.log('🧪 Testing manual click simulation...');
    
    // Get current total
    const currentTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
    console.log('📊 Current total:', currentTotal);
    
    // Test next-day option
    const nextDayOption = document.querySelector('input[name="delivery"][value="next-day"]');
    if (nextDayOption) {
        console.log('🔄 Testing next-day delivery...');
        console.log('Before click - checked:', nextDayOption.checked);
        
        // Manually set checked
        nextDayOption.checked = true;
        console.log('After manual check - checked:', nextDayOption.checked);
        
        // Fire change event
        const changeEvent = new Event('change', { bubbles: true });
        nextDayOption.dispatchEvent(changeEvent);
        
        // Check result
        setTimeout(() => {
            const newTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
            console.log('📊 New total after change:', newTotal);
            console.log('💡 Total changed:', currentTotal !== newTotal ? 'YES' : 'NO');
        }, 100);
    }
    
    // Test same-day option
    setTimeout(() => {
        const sameDayOption = document.querySelector('input[name="delivery"][value="same-day"]');
        if (sameDayOption) {
            console.log('🔄 Testing same-day delivery...');
            sameDayOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            sameDayOption.dispatchEvent(changeEvent);
            
            setTimeout(() => {
                const finalTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
                console.log('📊 Final total after same-day:', finalTotal);
            }, 100);
        }
    }, 500);
    
    // Reset to standard
    setTimeout(() => {
        const standardOption = document.querySelector('input[name="delivery"][value="standard"]');
        if (standardOption) {
            standardOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            standardOption.dispatchEvent(changeEvent);
            console.log('🔄 Reset to standard delivery');
        }
    }, 1000);
}

// Test 5: Direct function call
setTimeout(() => {
    console.log('🔧 Testing direct function calls...');
    
    if (typeof getDeliveryMarkupFromData === 'function') {
        const markup = getDeliveryMarkupFromData();
        console.log('📊 Current delivery markup:', markup);
    }
    
    if (typeof updateSmartQuote === 'function') {
        console.log('🔄 Calling updateSmartQuote directly...');
        updateSmartQuote(1);
        const totalAfterUpdate = document.getElementById('quote-total')?.textContent || 'Unknown';
        console.log('📊 Total after direct updateSmartQuote:', totalAfterUpdate);
    }
}, 1500);

console.log('🔥 ULTIMATE DELIVERY DEBUG COMPLETE - Check results above');