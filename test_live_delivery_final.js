// Final comprehensive test untuk live delivery functionality
// Copy paste this script in browser console at http://localhost:8000/products/inkjet-printing/banner

console.log('🎯 FINAL DELIVERY FUNCTIONALITY TEST STARTED');
console.log('================================================================');

// Test 1: Verify all elements exist
console.log('🔍 STEP 1: Checking required elements...');

const deliveryOptions = document.querySelectorAll('input[name="delivery"]');
console.log(`✅ Delivery options found: ${deliveryOptions.length}`);

const smartQuoteElements = {
    'sqft-display': document.getElementById('quote-sqft-display'),
    'material-name': document.getElementById('quote-material-name'), 
    'material-rate': document.getElementById('quote-material-rate'),
    'machine-cost': document.getElementById('quote-machine-cost'),
    'quantity': document.getElementById('quote-quantity'),
    'subtotal': document.getElementById('quote-subtotal'),
    'sst': document.getElementById('quote-sst'),
    'delivery-name': document.getElementById('quote-delivery-name'),
    'delivery-cost': document.getElementById('quote-delivery-cost'),
    'delivery-row': document.getElementById('quote-delivery-row'),
    'total': document.getElementById('quote-total')
};

console.log('📱 Smart Quote elements status:');
Object.entries(smartQuoteElements).forEach(([key, element]) => {
    if (element) {
        console.log(`✅ ${key}: Found - "${element.textContent.trim()}"`);
    } else {
        console.log(`❌ ${key}: NOT FOUND`);
    }
});

// Test 2: Check functions
console.log('\n🔧 STEP 2: Checking function availability...');
const requiredFunctions = [
    'updateDeliveryDisplayDirect',
    'getDeliveryMarkupFromData', 
    'getMaterialPriceFromData',
    'getMachineCostFromData',
    'updateSmartQuote'
];

requiredFunctions.forEach(funcName => {
    const available = typeof window[funcName] === 'function';
    console.log(`${available ? '✅' : '❌'} ${funcName}: ${available ? 'Available' : 'NOT FOUND'}`);
});

// Test 3: Get current state
console.log('\n📊 STEP 3: Current state analysis...');
const currentTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
const currentDelivery = document.querySelector('input[name="delivery"]:checked');
console.log('💰 Current total:', currentTotal);
console.log('🚚 Current delivery:', currentDelivery ? `${currentDelivery.value} (markup: ${currentDelivery.getAttribute('data-delivery-markup')})` : 'None selected');

// Test 4: Live delivery change simulation
console.log('\n🧪 STEP 4: Testing live delivery changes...');
console.log('This test will change delivery options and check if Smart Quote updates automatically...');

let testResults = [];

function recordTest(testName, beforeValue, afterValue, expectedChange) {
    const success = beforeValue !== afterValue;
    testResults.push({
        test: testName,
        before: beforeValue,
        after: afterValue,
        changed: success,
        expected: expectedChange
    });
    
    console.log(`${success ? '✅' : '❌'} ${testName}:`);
    console.log(`   Before: ${beforeValue}`);
    console.log(`   After: ${afterValue}`);
    console.log(`   Changed: ${success ? 'YES' : 'NO'} (Expected: ${expectedChange ? 'YES' : 'NO'})`);
    return success;
}

// Set up test sequence
let testStep = 0;

function runNextTest() {
    testStep++;
    
    if (testStep === 1) {
        // Test Standard Delivery (should be free)
        console.log('\n🔄 Testing Standard Delivery...');
        const standardOption = document.querySelector('input[name="delivery"][value="standard"]');
        
        if (standardOption) {
            const beforeTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
            const beforeDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
            
            standardOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            standardOption.dispatchEvent(changeEvent);
            
            setTimeout(() => {
                const afterTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
                const afterDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
                
                recordTest('Standard Delivery Total', beforeTotal, afterTotal, false); // May not change if already selected
                recordTest('Standard Delivery Cost', beforeDelivery, afterDelivery, true); // Should change to "Free"
                
                setTimeout(runNextTest, 1000);
            }, 300);
        } else {
            console.log('❌ Standard delivery option not found');
            setTimeout(runNextTest, 500);
        }
    }
    
    else if (testStep === 2) {
        // Test Next Day Delivery (+30%)
        console.log('\n🔄 Testing Next Day Delivery (+30%)...');
        const nextDayOption = document.querySelector('input[name="delivery"][value="next-day"]');
        
        if (nextDayOption) {
            const beforeTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
            const beforeDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
            
            nextDayOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            nextDayOption.dispatchEvent(changeEvent);
            
            setTimeout(() => {
                const afterTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
                const afterDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
                
                recordTest('Next Day Total Increase', beforeTotal, afterTotal, true); // Should increase by 30%
                recordTest('Next Day Delivery Cost', beforeDelivery, afterDelivery, true); // Should show +RM amount
                
                setTimeout(runNextTest, 1000);
            }, 300);
        } else {
            console.log('❌ Next day delivery option not found');
            setTimeout(runNextTest, 500);
        }
    }
    
    else if (testStep === 3) {
        // Test Same Day Delivery (+50%)
        console.log('\n🔄 Testing Same Day Delivery (+50%)...');
        const sameDayOption = document.querySelector('input[name="delivery"][value="same-day"]');
        
        if (sameDayOption) {
            const beforeTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
            const beforeDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
            
            sameDayOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            sameDayOption.dispatchEvent(changeEvent);
            
            setTimeout(() => {
                const afterTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
                const afterDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
                
                recordTest('Same Day Total Increase', beforeTotal, afterTotal, true); // Should increase by 50%
                recordTest('Same Day Delivery Cost', beforeDelivery, afterDelivery, true); // Should show +RM amount
                
                setTimeout(runNextTest, 1000);
            }, 300);
        } else {
            console.log('❌ Same day delivery option not found');
            setTimeout(runNextTest, 500);
        }
    }
    
    else if (testStep === 4) {
        // Reset to Standard
        console.log('\n🔄 Resetting to Standard...');
        const standardOption = document.querySelector('input[name="delivery"][value="standard"]');
        
        if (standardOption) {
            standardOption.checked = true;
            const changeEvent = new Event('change', { bubbles: true });
            standardOption.dispatchEvent(changeEvent);
            
            setTimeout(() => {
                const finalTotal = document.getElementById('quote-total')?.textContent || 'Unknown';
                const finalDelivery = document.getElementById('quote-delivery-cost')?.textContent || 'Unknown';
                
                console.log('🎯 Reset completed - Final total:', finalTotal);
                console.log('🎯 Reset completed - Final delivery:', finalDelivery);
                
                setTimeout(showFinalResults, 500);
            }, 300);
        } else {
            setTimeout(showFinalResults, 500);
        }
    }
}

function showFinalResults() {
    console.log('\n🏁 FINAL TEST RESULTS');
    console.log('================================================================');
    
    const passedTests = testResults.filter(result => result.changed === result.expected).length;
    const totalTests = testResults.length;
    const passRate = ((passedTests / totalTests) * 100).toFixed(1);
    
    console.log(`📊 Overall Result: ${passedTests}/${totalTests} tests passed (${passRate}%)`);
    console.log(`🎯 Success Rate: ${passRate >= 80 ? '✅ EXCELLENT' : passRate >= 60 ? '⚠️ NEEDS WORK' : '❌ FAILED'}`);
    
    // Detailed results
    console.log('\n📝 Detailed Results:');
    testResults.forEach((result, index) => {
        const status = result.changed === result.expected ? '✅' : '❌';
        console.log(`${status} Test ${index + 1}: ${result.test}`);
        if (result.changed !== result.expected) {
            console.log(`   ⚠️  Expected change: ${result.expected ? 'YES' : 'NO'}, Got: ${result.changed ? 'YES' : 'NO'}`);
        }
    });
    
    if (passRate >= 80) {
        console.log('\n🎉 DELIVERY FUNCTIONALITY IS WORKING CORRECTLY!');
        console.log('✅ Users can now select delivery options and see immediate price updates');
    } else {
        console.log('\n⚠️ DELIVERY FUNCTIONALITY NEEDS FIXES');
        console.log('❌ Some delivery changes are not triggering immediate updates');
    }
    
    console.log('\n🔥 TEST COMPLETED - Check results above for detailed analysis');
}

// Start the test sequence
setTimeout(runNextTest, 1000);

console.log('⏳ Test sequence starting in 1 second...');
console.log('📺 Watch the Smart Quote section for live updates!');