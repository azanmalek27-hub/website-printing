// Debug script untuk test delivery functionality
console.log('🔧 Starting Delivery Debug...');

// Test 1: Check if delivery options exist
const deliveryOptions = document.querySelectorAll('input[name="delivery"]');
console.log('🚚 Found delivery options:', deliveryOptions.length);

deliveryOptions.forEach((option, index) => {
    console.log(`Option ${index + 1}:`, {
        value: option.value,
        markup: option.getAttribute('data-delivery-markup'),
        name: option.getAttribute('data-delivery-name'),
        checked: option.checked
    });
});

// Test 2: Check Smart Quote elements
const smartQuoteElements = [
    'quote-delivery-name',
    'quote-delivery-cost',
    'quote-total'
];

console.log('📱 Smart Quote elements:');
smartQuoteElements.forEach(id => {
    const element = document.getElementById(id);
    console.log(`${id}:`, element ? '✅ Found' : '❌ Not found', element?.textContent);
});

// Test 3: Manual delivery change test
if (deliveryOptions.length > 0) {
    console.log('🧪 Testing manual delivery change...');
    
    // Simulate clicking next-day option
    const nextDayOption = document.querySelector('input[name="delivery"][value="next-day"]');
    if (nextDayOption) {
        console.log('🔄 Simulating click on next-day delivery...');
        nextDayOption.checked = true;
        
        // Fire change event
        const changeEvent = new Event('change', { bubbles: true });
        nextDayOption.dispatchEvent(changeEvent);
        
        console.log('📊 After change - Total element content:', document.getElementById('quote-total')?.textContent);
    }
}

// Test 4: Check if functions exist
const functionTests = [
    'getDeliveryMarkupFromData',
    'updateSmartQuote',
    'handleDeliveryChange'
];

console.log('🔧 Function availability:');
functionTests.forEach(funcName => {
    console.log(`${funcName}:`, typeof window[funcName] !== 'undefined' ? '✅ Available' : '❌ Not found');
});

// Test 5: Try direct function calls
if (typeof getDeliveryMarkupFromData !== 'undefined') {
    const currentMarkup = getDeliveryMarkupFromData();
    console.log('📊 Current delivery markup:', currentMarkup);
}

console.log('🔧 Delivery Debug Complete');