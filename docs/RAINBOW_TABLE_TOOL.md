# Rainbow Table Simulation Tool

## Overview

An educational simulation demonstrating how attackers use precomputed hash tables (rainbow tables) to reverse weak hash functions like MD5 and SHA-1.

## Features

### 1. Hash Input Panel
- Input field for hash value
- Algorithm selector (MD5/SHA-1)
- Sample hash buttons for quick testing
- Salt toggle (simulation mode)

### 2. Rainbow Lookup Simulation
- Searches precomputed dataset (100 common passwords)
- Returns plaintext if hash matches
- Shows "Not found" if hash is not in dataset
- Simulates salt protection when enabled

### 3. Step-by-Step Visualization
Visualizes the attack process:
1. Hash received
2. Lookup in rainbow table
3. Match found / No match
4. Result (password recovered or not)

### 4. Educational Content
- What is a rainbow table?
- Why MD5/SHA-1 are vulnerable
- Why salt breaks rainbow tables
- Why SHA-256 is practical to protect against this

## Files Created

### Backend
- `app/Http/Controllers/Tools/RainbowTableController.php` - Main controller with lookup logic
- `database/data/rainbow_table_sample.json` - Sample dataset of 100 common passwords

### Frontend
- `resources/js/pages/tools/RainbowTable.vue` - Vue component with full UI

### Routes
- `routes/web.php` - Added routes:
  - `GET /tools/rainbow` - Main page
  - `POST /tools/rainbow/lookup` - Lookup endpoint
  - `GET /tools/rainbow/dataset` - Dataset info endpoint

### Navigation
- Added menu item to `resources/js/layouts/AppLayout.vue`

## Routes

```
GET  /tools/rainbow          → RainbowTable.vue
POST /tools/rainbow/lookup   → RainbowTableController::lookupHash()
GET  /tools/rainbow/dataset → RainbowTableController::getDataset()
```

## Dataset

The tool uses a controlled dataset of 100 common passwords (see `database/data/rainbow_table_sample.json`).

**Sample passwords include:**
- password, 123456, qwerty, admin, welcome
- letmein, monkey, dragon, master, hello
- And 90+ more common passwords

## Security Constraints

✅ **DO:**
- Use only internal precomputed dataset
- Limit to 100-500 entries
- Educational simulation only
- Show salt protection effect

❌ **DON'T:**
- Implement real rainbow tables
- Allow large datasets
- Allow user-uploaded wordlists
- Simulate brute force attacks

## How It Works

### Normal Lookup (Unsalted)
```
User enters hash → System searches dataset → Match found → Return plaintext
```

### Salted Lookup (Simulation)
```
User enables salt → Hash is modified → No match in table → Show protection message
```

## Educational Value

Students learn:
1. **Hashes are deterministic** - Same input always produces same hash
2. **Attackers precompute** - They don't crack in real-time, they look up
3. **Weak hashes are vulnerable** - MD5/SHA-1 can be precomputed
4. **Salt is essential** - Makes each hash unique, breaking rainbow tables
5. **Modern algorithms help** - SHA-256 is too slow for practical rainbow tables

## Testing

1. Visit `/tools/rainbow` (must be logged in)
2. Try sample hashes:
   - MD5: `5f4dcc3b5aa765d61d8327deb882cf99` → "password"
   - MD5: `d033e22ae348aeb5660fc2140aec3585` → "admin"
   - SHA-1: `10adc29c447a8b7749d40d26c4e7f1f1c5c95b7c` → "password"
3. Enable "Apply Salt" and try again - should show "No match"
4. Enter a hash not in dataset - should show "Not found"

## Future Enhancements (Not Implemented)

- Larger dataset (still controlled)
- Visual comparison of MD5 vs SHA-1 vs SHA-256
- Real salt demonstration with actual bcrypt hashes
- Export lookup results (for admin only)
