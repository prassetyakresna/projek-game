# 🧪 Testing Guide - Dashboard Admin

## Pre-Testing Checklist

### ✅ Requirements
- [ ] XAMPP/WAMP/LAMP installed
- [ ] PHP 7.4+ running
- [ ] MySQL/MariaDB running
- [ ] Browser (Chrome/Firefox/Edge)
- [ ] Internet connection (for CDN)

### ✅ Setup
- [ ] Database created
- [ ] Tables imported
- [ ] Sample data inserted
- [ ] Config file updated
- [ ] Admin account created

## 🔍 Testing Scenarios

### 1. Database Testing

#### Test Connection
```php
// Test file: test-connection.php
<?php
require_once 'includes/config.php';

try {
    $stmt = $pdo->query("SELECT 1");
    echo "✅ Database connection successful!";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage();
}
?>
```

#### Test Tables
```sql
-- Run in phpMyAdmin or MySQL CLI
SHOW TABLES;

-- Expected tables:
-- users, games, achievements, provinces, 
-- activity_logs, system_stats, game_sessions,
-- user_achievements, province_learning, 
-- feedback, reports
```

#### Test Sample Data
```sql
-- Check if sample data exists
SELECT COUNT(*) FROM games;
SELECT COUNT(*) FROM system_stats;
SELECT COUNT(*) FROM achievements;

-- Should return > 0 for each
```

### 2. API Endpoint Testing

#### Test User Stats API
```bash
# Via browser or curl
http://localhost/projek_game/admin/api/get-user-stats.php

# Expected output:
{
  "labels": ["01 Jan", "02 Jan", ...],
  "activeUsers": [45, 52, ...],
  "newUsers": [8, 12, ...]
}
```

#### Test All APIs
```javascript
// Run in browser console
const apis = [
    'get-user-stats.php',
    'get-game-stats.php',
    'get-daily-activity.php',
    'get-user-growth.php',
    'get-achievement-stats.php',
    'get-playtime-stats.php',
    'get-province-stats.php',
    'get-rating-stats.php',
    'get-game-performance.php'
];

apis.forEach(api => {
    fetch(`api/${api}`)
        .then(r => r.json())
        .then(data => console.log(`✅ ${api}:`, data))
        .catch(err => console.error(`❌ ${api}:`, err));
});
```

### 3. Frontend Testing

#### Test Chart.js Loading
```javascript
// Run in browser console
console.log('Chart.js version:', Chart.version);
// Should output: 4.4.3 or similar
```

#### Test All Charts Render
```javascript
// Run in browser console after page load
const charts = [
    'userStatsChart',
    'gamePopularityChart',
    'dailyActivityChart',
    'userGrowthChart',
    'achievementChart',
    'playTimeChart',
    'provinceChart',
    'ratingChart',
    'gamePerformanceChart'
];

charts.forEach(id => {
    const canvas = document.getElementById(id);
    if (canvas) {
        console.log(`✅ ${id} exists`);
    } else {
        console.error(`❌ ${id} not found`);
    }
});
```

#### Test Animations
```javascript
// Check if animations are working
const statCards = document.querySelectorAll('.stat-card');
console.log(`Found ${statCards.length} stat cards`);
// Should output: Found 6 stat cards

const chartCards = document.querySelectorAll('.chart-card');
console.log(`Found ${chartCards.length} chart cards`);
// Should output: Found 9 chart cards
```

### 4. Responsive Testing

#### Desktop (> 1024px)
- [ ] Sidebar visible
- [ ] 3 columns for stats
- [ ] 2 columns for charts
- [ ] All elements aligned
- [ ] No horizontal scroll

#### Tablet (768px - 1024px)
- [ ] Sidebar collapsible
- [ ] 2 columns layout
- [ ] Charts responsive
- [ ] Touch-friendly

#### Mobile (< 768px)
- [ ] Sidebar hidden
- [ ] 1 column layout
- [ ] Charts stack vertically
- [ ] Buttons large enough
- [ ] No overflow

### 5. Performance Testing

#### Load Time
```javascript
// Run in browser console
window.addEventListener('load', () => {
    const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
    console.log(`Page load time: ${loadTime}ms`);
    // Should be < 3000ms
});
```

#### Chart Render Time
```javascript
// Add to admin-charts.js
console.time('Chart Render');
// ... chart initialization
console.timeEnd('Chart Render');
// Should be < 500ms per chart
```

#### Memory Usage
```javascript
// Run in browser console
console.log('Memory:', performance.memory);
// Check usedJSHeapSize
```

### 6. Browser Compatibility

#### Chrome/Edge
- [ ] All charts render
- [ ] Animations smooth
- [ ] No console errors
- [ ] Responsive works

#### Firefox
- [ ] All charts render
- [ ] Animations smooth
- [ ] No console errors
- [ ] Responsive works

#### Safari
- [ ] All charts render
- [ ] Animations smooth
- [ ] No console errors
- [ ] Responsive works

### 7. Functionality Testing

#### Statistics Cards
- [ ] All 6 cards display
- [ ] Numbers are correct
- [ ] Badges show data
- [ ] Hover effects work
- [ ] Icons display

#### Charts
- [ ] All 9 charts render
- [ ] Data is accurate
- [ ] Legends display
- [ ] Tooltips work
- [ ] Hover effects work
- [ ] Colors correct

#### Quick Actions
- [ ] All 6 buttons display
- [ ] Links work
- [ ] Hover effects work
- [ ] Icons display

#### Recent Activity
- [ ] Activities display
- [ ] Icons correct
- [ ] Time ago works
- [ ] Scrollable

#### Top Users
- [ ] Table displays
- [ ] Ranks correct
- [ ] Badges show
- [ ] Data accurate

#### Reports
- [ ] Table displays
- [ ] Badges show
- [ ] Data accurate

#### Real-time Clock
- [ ] Clock displays
- [ ] Updates every second
- [ ] Date correct
- [ ] Format correct

### 8. Security Testing

#### SQL Injection
```php
// Try accessing with malicious input
// Should be protected by PDO prepared statements
```

#### XSS
```php
// Try injecting script tags
// Should be sanitized by htmlspecialchars()
```

#### Session
```php
// Try accessing without login
// Should redirect to login page
```

### 9. Error Handling

#### Database Error
```php
// Stop MySQL service
// Access dashboard
// Should show error message
```

#### API Error
```javascript
// Rename API file
// Check console
// Should show error in console
```

#### Chart Error
```javascript
// Remove Chart.js CDN
// Reload page
// Should show error or fallback
```

### 10. Auto-refresh Testing

#### Test Auto-refresh
```javascript
// Wait 5 minutes
// Page should auto-reload
// Check console for message:
// "Auto-refreshing dashboard stats..."
```

## 🐛 Common Issues & Solutions

### Issue 1: Charts not displaying
**Symptoms:**
- Empty chart areas
- No error in console

**Solutions:**
1. Check if Chart.js CDN loaded
2. Check API endpoints return data
3. Check browser console for errors
4. Clear browser cache

**Test:**
```javascript
console.log(typeof Chart); // Should output: "function"
```

### Issue 2: API returns empty data
**Symptoms:**
- Charts show "No data"
- Empty arrays in API response

**Solutions:**
1. Check database has data
2. Run sample data SQL
3. Check database connection
4. Check table names

**Test:**
```sql
SELECT * FROM games LIMIT 1;
SELECT * FROM system_stats LIMIT 1;
```

### Issue 3: Styling not applied
**Symptoms:**
- Plain white background
- No colors
- No animations

**Solutions:**
1. Check CSS file path
2. Clear browser cache
3. Hard reload (Ctrl+Shift+R)
4. Check browser console

**Test:**
```javascript
const styles = getComputedStyle(document.body);
console.log(styles.background); // Should show gradient
```

### Issue 4: Responsive not working
**Symptoms:**
- Layout broken on mobile
- Horizontal scroll
- Elements overlap

**Solutions:**
1. Check viewport meta tag
2. Test in browser DevTools
3. Check CSS media queries
4. Clear cache

**Test:**
```javascript
console.log(window.innerWidth); // Check viewport width
```

### Issue 5: Auto-refresh not working
**Symptoms:**
- Page doesn't reload after 5 minutes

**Solutions:**
1. Check chart-loader.js loaded
2. Check console for errors
3. Check setInterval function

**Test:**
```javascript
// Check if interval is set
console.log('Intervals:', window.setInterval.length);
```

## 📊 Test Results Template

### Test Report

**Date:** ___________  
**Tester:** ___________  
**Browser:** ___________  
**Device:** ___________

#### Database Tests
- [ ] Connection: ✅ / ❌
- [ ] Tables: ✅ / ❌
- [ ] Sample Data: ✅ / ❌

#### API Tests
- [ ] User Stats: ✅ / ❌
- [ ] Game Stats: ✅ / ❌
- [ ] Daily Activity: ✅ / ❌
- [ ] User Growth: ✅ / ❌
- [ ] Achievement: ✅ / ❌
- [ ] Play Time: ✅ / ❌
- [ ] Province: ✅ / ❌
- [ ] Rating: ✅ / ❌
- [ ] Performance: ✅ / ❌

#### Frontend Tests
- [ ] Chart.js Loaded: ✅ / ❌
- [ ] All Charts Render: ✅ / ❌
- [ ] Animations Work: ✅ / ❌
- [ ] Responsive: ✅ / ❌

#### Functionality Tests
- [ ] Statistics Cards: ✅ / ❌
- [ ] Charts: ✅ / ❌
- [ ] Quick Actions: ✅ / ❌
- [ ] Recent Activity: ✅ / ❌
- [ ] Top Users: ✅ / ❌
- [ ] Reports: ✅ / ❌
- [ ] Clock: ✅ / ❌

#### Performance Tests
- [ ] Load Time < 3s: ✅ / ❌
- [ ] No Memory Leaks: ✅ / ❌
- [ ] Smooth Animations: ✅ / ❌

#### Security Tests
- [ ] SQL Injection Protected: ✅ / ❌
- [ ] XSS Protected: ✅ / ❌
- [ ] Session Secure: ✅ / ❌

**Overall Result:** ✅ PASS / ❌ FAIL

**Notes:**
_________________________________
_________________________________
_________________________________

## 🚀 Automated Testing (Optional)

### PHPUnit Tests
```php
// tests/DashboardTest.php
class DashboardTest extends TestCase {
    public function testDatabaseConnection() {
        // Test code
    }
    
    public function testAPIEndpoints() {
        // Test code
    }
}
```

### JavaScript Tests
```javascript
// tests/charts.test.js
describe('Dashboard Charts', () => {
    test('Chart.js is loaded', () => {
        expect(typeof Chart).toBe('function');
    });
    
    test('All charts render', () => {
        // Test code
    });
});
```

## 📝 Testing Checklist

### Before Release
- [ ] All tests passed
- [ ] No console errors
- [ ] No PHP errors
- [ ] Responsive tested
- [ ] Performance optimized
- [ ] Security checked
- [ ] Documentation complete
- [ ] Sample data works
- [ ] Backup created

### After Release
- [ ] Monitor errors
- [ ] Check performance
- [ ] Gather feedback
- [ ] Fix bugs
- [ ] Update documentation

## 🎯 Success Criteria

Dashboard is ready when:
- ✅ All 9 charts display correctly
- ✅ All API endpoints return data
- ✅ No console errors
- ✅ Responsive on all devices
- ✅ Load time < 3 seconds
- ✅ Animations smooth
- ✅ Auto-refresh works
- ✅ Security measures in place
- ✅ Documentation complete

---

**Happy Testing! 🧪**

Remember: Test early, test often, test thoroughly!
