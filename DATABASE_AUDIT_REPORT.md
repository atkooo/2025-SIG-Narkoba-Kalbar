# Database Structure Audit & Best Practices Analysis

## 📊 **Current Database Structure Overview**

### **Core Tables**
1. **users** - User management
2. **cases** - Main case records
3. **suspects** - Suspect information
4. **evidence** - Evidence management
5. **locations** - Location data
6. **drug_types** - Drug type reference
7. **reports** - Report management
8. **report_followups** - Report follow-ups

### **Junction/Relationship Tables**
1. **case_suspects** - Many-to-many: Cases ↔ Suspects
2. **case_locations** - Many-to-many: Cases ↔ Locations
3. **case_status_logs** - Case status history
4. **evidence_histories** - Evidence change tracking

---

## ✅ **What's Working Well**

### **1. Proper Foreign Key Relationships**
- ✅ All foreign keys are properly defined
- ✅ Appropriate cascade/set null behaviors
- ✅ Consistent naming conventions

### **2. Good Indexing Strategy**
- ✅ Composite indexes on frequently queried columns
- ✅ Unique constraints where appropriate
- ✅ Primary keys properly defined

### **3. Data Integrity**
- ✅ Enum fields for status values
- ✅ Proper data types (decimal for coordinates, datetime for dates)
- ✅ Nullable fields handled correctly

### **4. Eloquent Relationships**
- ✅ All relationships properly defined in models
- ✅ Consistent naming conventions
- ✅ Proper use of BelongsTo/HasMany

---

## ⚠️ **Issues & Areas for Improvement**

### **1. CRITICAL: Missing Relationships in User Model**

**Problem**: User model lacks relationships to other entities
```php
// User.php - MISSING RELATIONSHIPS
class User extends Authenticatable
{
    // ❌ Missing relationships to cases, reports, evidence, etc.
}
```

**Solution**: Add missing relationships
```php
// User.php - SHOULD HAVE
class User extends Authenticatable
{
    // Cases reported by this user
    public function reportedCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'reported_by', 'user_id');
    }
    
    // Cases handled by this user
    public function handledCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'handled_by', 'user_id');
    }
    
    // Reports created by this user
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id', 'user_id');
    }
    
    // Reports approved by this user
    public function approvedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'approved_by', 'user_id');
    }
    
    // Evidence collected by this user
    public function collectedEvidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'collected_by', 'user_id');
    }
    
    // Case status changes made by this user
    public function caseStatusChanges(): HasMany
    {
        return $this->hasMany(CaseStatusLog::class, 'changed_by', 'user_id');
    }
    
    // Report followups submitted by this user
    public function reportFollowups(): HasMany
    {
        return $this->hasMany(ReportFollowup::class, 'submitted_by', 'user_id');
    }
    
    // Evidence history changes made by this user
    public function evidenceHistories(): HasMany
    {
        return $this->hasMany(EvidenceHistory::class, 'user_id', 'user_id');
    }
}
```

### **2. CRITICAL: Missing Relationships in Location Model**

**Problem**: Location model lacks relationships to reports and evidence
```php
// Location.php - MISSING RELATIONSHIPS
class Location extends Model
{
    // ❌ Missing relationships to reports, evidence
}
```

**Solution**: Add missing relationships
```php
// Location.php - SHOULD HAVE
class Location extends Model
{
    // Reports associated with this location
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'location_id', 'location_id');
    }
    
    // Evidence stored at this location
    public function evidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'location_id', 'location_id');
    }
    
    // Suspects arrested at this location
    public function arrestedSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'location_id', 'location_id');
    }
}
```

### **3. CRITICAL: Missing Relationships in Suspect Model**

**Problem**: Suspect model lacks relationships to cases through case_suspects
```php
// Suspect.php - MISSING RELATIONSHIPS
class Suspect extends Model
{
    // ❌ Missing relationship to cases through case_suspects
}
```

**Solution**: Add missing relationships
```php
// Suspect.php - SHOULD HAVE
class Suspect extends Model
{
    // Cases where this suspect is involved
    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(CaseModel::class, 'case_suspects', 'suspect_id', 'case_id')
                    ->withPivot(['role_in_case', 'arrest_date', 'location_id', 'notes'])
                    ->withTimestamps();
    }
    
    // Get all case_suspect records for this suspect
    public function caseSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'suspect_id', 'suspect_id');
    }
}
```

### **4. CRITICAL: Missing Relationships in CaseModel**

**Problem**: CaseModel lacks many-to-many relationship to suspects
```php
// CaseModel.php - MISSING RELATIONSHIPS
class CaseModel extends Model
{
    // ❌ Missing many-to-many relationship to suspects
}
```

**Solution**: Add missing relationships
```php
// CaseModel.php - SHOULD HAVE
class CaseModel extends Model
{
    // Suspects involved in this case
    public function suspects(): BelongsToMany
    {
        return $this->belongsToMany(Suspect::class, 'case_suspects', 'case_id', 'suspect_id')
                    ->withPivot(['role_in_case', 'arrest_date', 'location_id', 'notes'])
                    ->withTimestamps();
    }
    
    // Additional locations related to this case
    public function additionalLocations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'case_locations', 'case_id', 'location_id')
                    ->withPivot(['location_role', 'description'])
                    ->withTimestamps();
    }
}
```

### **5. MEDIUM: Missing Soft Deletes**

**Problem**: No soft deletes implemented for critical data
```php
// Should have soft deletes for:
- CaseModel (cases)
- Suspect (suspects) 
- Evidence (evidence)
- Report (reports)
```

**Solution**: Add soft deletes
```php
// Add to models
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseModel extends Model
{
    use SoftDeletes;
    
    protected $dates = ['deleted_at'];
}

// Add to migrations
$table->softDeletes();
```

### **6. MEDIUM: Missing Timestamps in Junction Tables**

**Problem**: case_suspects and case_locations lack timestamps
```php
// case_suspects table - MISSING
$table->timestamps(); // ❌ Missing

// case_locations table - MISSING  
$table->timestamps(); // ❌ Missing
```

**Solution**: Add timestamps to junction tables
```php
// In migrations
$table->timestamps();
```

### **7. MEDIUM: Missing Validation Rules**

**Problem**: No validation rules defined in models
```php
// Models should have validation rules
class CaseModel extends Model
{
    // ❌ Missing validation rules
}
```

**Solution**: Add validation rules
```php
// CaseModel.php - SHOULD HAVE
class CaseModel extends Model
{
    public static function validationRules(): array
    {
        return [
            'incident_date' => 'required|date',
            'location_id' => 'required|exists:locations,location_id',
            'status' => 'required|in:dilaporkan,investigasi,pengembangan,kasasi,ditutup',
            'source' => 'required|in:laporan,internal',
            'description' => 'required|string|max:1000',
            'reported_by' => 'nullable|exists:users,user_id',
            'handled_by' => 'required|exists:users,user_id',
        ];
    }
}
```

### **8. LOW: Missing Scopes**

**Problem**: Models lack useful query scopes
```php
// Models should have scopes for common queries
class CaseModel extends Model
{
    // ❌ Missing useful scopes
}
```

**Solution**: Add useful scopes
```php
// CaseModel.php - SHOULD HAVE
class CaseModel extends Model
{
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['dilaporkan', 'investigasi', 'pengembangan']);
    }
    
    public function scopeClosed($query)
    {
        return $query->where('status', 'ditutup');
    }
    
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    
    public function scopeByUnit($query, $unit)
    {
        return $query->where('unit', $unit);
    }
    
    public function scopeWithReports($query)
    {
        return $query->has('reports');
    }
    
    public function scopeWithoutReports($query)
    {
        return $query->doesntHave('reports');
    }
}
```

---

## 🚀 **Best Practices Recommendations**

### **1. Database Design Best Practices**

#### **A. Naming Conventions**
```php
// ✅ GOOD - Current naming is good
- Table names: snake_case (cases, case_suspects)
- Column names: snake_case (case_id, incident_date)
- Foreign keys: {table}_id (case_id, user_id)
- Primary keys: {table}_id (case_id, user_id)

// ✅ CONSISTENT - Keep current pattern
```

#### **B. Index Strategy**
```php
// ✅ GOOD - Current indexes are appropriate
- Primary keys: All tables have proper PKs
- Foreign keys: All FKs are indexed
- Composite indexes: Good for status + date queries
- Unique constraints: Appropriate (case_number, report_number)

// 🔧 ADDITIONAL RECOMMENDATIONS
- Add index on reports.submitted_at for date range queries
- Add index on evidence.collected_at for evidence tracking
- Add index on case_status_logs.changed_at for timeline queries
```

#### **C. Data Types**
```php
// ✅ GOOD - Current data types are appropriate
- DECIMAL(6) for coordinates (latitude, longitude)
- DECIMAL(10,2) for quantities
- ENUM for status fields
- JSON for photos array
- DATETIME for timestamps

// 🔧 MINOR IMPROVEMENTS
- Consider using DECIMAL(8,6) for coordinates (more precision)
- Consider using DECIMAL(15,3) for quantities (larger amounts)
```

### **2. Laravel Eloquent Best Practices**

#### **A. Model Organization**
```php
// ✅ GOOD - Current organization
- Models in app/Models/
- Proper namespace usage
- HasFactory trait usage

// 🔧 IMPROVEMENTS
- Add model docblocks
- Add relationship docblocks
- Add method docblocks
```

#### **B. Relationship Definitions**
```php
// ✅ GOOD - Current relationships are well-defined
- Proper use of BelongsTo/HasMany
- Consistent naming
- Proper foreign key specifications

// 🔧 IMPROVEMENTS NEEDED
- Add missing relationships (as identified above)
- Add relationship docblocks
- Consider adding relationship caching for frequently accessed data
```

#### **C. Query Optimization**
```php
// ✅ GOOD - Current query patterns
- Proper use of with() for eager loading
- Appropriate use of has()/doesntHave()

// 🔧 IMPROVEMENTS
- Add query scopes for common patterns
- Consider adding query result caching
- Add database query logging for optimization
```

### **3. Security Best Practices**

#### **A. Mass Assignment Protection**
```php
// ✅ GOOD - Current fillable arrays are appropriate
- All models have proper fillable arrays
- Sensitive fields are protected

// 🔧 IMPROVEMENTS
- Add hidden arrays for sensitive data
- Consider using guarded instead of fillable for better security
```

#### **B. Data Validation**
```php
// ✅ GOOD - Current validation in controllers
- Proper validation rules in controllers
- Appropriate error handling

// 🔧 IMPROVEMENTS
- Move validation rules to models
- Add form request classes
- Add database-level constraints where appropriate
```

### **4. Performance Best Practices**

#### **A. Database Optimization**
```php
// ✅ GOOD - Current database structure
- Proper indexing
- Appropriate data types
- Good normalization

// 🔧 IMPROVEMENTS
- Add database query monitoring
- Consider adding read replicas for reporting
- Add database connection pooling
```

#### **B. Application Optimization**
```php
// ✅ GOOD - Current application structure
- Proper use of Eloquent relationships
- Appropriate use of collections

// 🔧 IMPROVEMENTS
- Add query result caching
- Consider adding Redis for session storage
- Add application performance monitoring
```

---

## 📋 **Action Plan - Priority Order**

### **🔴 HIGH PRIORITY (Critical Issues)**
1. **Add missing relationships to User model**
2. **Add missing relationships to Location model**
3. **Add missing relationships to Suspect model**
4. **Add missing relationships to CaseModel**

### **🟡 MEDIUM PRIORITY (Important Improvements)**
5. **Add soft deletes to critical models**
6. **Add timestamps to junction tables**
7. **Add validation rules to models**
8. **Add useful query scopes**

### **🟢 LOW PRIORITY (Nice to Have)**
9. **Add model docblocks**
10. **Add query result caching**
11. **Add database monitoring**
12. **Add performance optimization**

---

## 🎯 **Implementation Examples**

### **1. Complete User Model with Relationships**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username', 'email', 'password', 'full_name', 
        'phone_number', 'profile_image', 'role', 'is_active'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    // Relationships
    public function reportedCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'reported_by', 'user_id');
    }
    
    public function handledCases(): HasMany
    {
        return $this->hasMany(CaseModel::class, 'handled_by', 'user_id');
    }
    
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id', 'user_id');
    }
    
    public function approvedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'approved_by', 'user_id');
    }
    
    public function collectedEvidence(): HasMany
    {
        return $this->hasMany(Evidence::class, 'collected_by', 'user_id');
    }
    
    public function caseStatusChanges(): HasMany
    {
        return $this->hasMany(CaseStatusLog::class, 'changed_by', 'user_id');
    }
    
    public function reportFollowups(): HasMany
    {
        return $this->hasMany(ReportFollowup::class, 'submitted_by', 'user_id');
    }
    
    public function evidenceHistories(): HasMany
    {
        return $this->hasMany(EvidenceHistory::class, 'user_id', 'user_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Helper methods
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    
    public function isInvestigator(): bool
    {
        return $this->role === 'investigator';
    }
    
    public function isReporter(): bool
    {
        return $this->role === 'reporter';
    }
    
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/profile_images/' . $this->profile_image);
        }
        return null;
    }
    
    public function getAvatarAttribute()
    {
        if ($this->profile_image) {
            return $this->profile_image_url;
        }
        return null;
    }
}
```

### **2. Complete Suspect Model with Relationships**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Suspect extends Model
{
    use HasFactory;

    protected $primaryKey = 'suspect_id';
    
    protected $fillable = [
        'full_name', 'nik', 'alias', 'father_name', 'nationality',
        'date_of_birth', 'birth_place', 'age', 'address', 
        'occupation', 'phone_number', 'gender'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function cases(): BelongsToMany
    {
        return $this->belongsToMany(CaseModel::class, 'case_suspects', 'suspect_id', 'case_id')
                    ->withPivot(['role_in_case', 'arrest_date', 'location_id', 'notes'])
                    ->withTimestamps();
    }

    public function caseSuspects(): HasMany
    {
        return $this->hasMany(CaseSuspect::class, 'suspect_id', 'suspect_id');
    }

    // Scopes
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }
    
    public function scopeByAgeRange($query, $minAge, $maxAge)
    {
        return $query->whereBetween('age', [$minAge, $maxAge]);
    }
    
    public function scopeByRole($query, $role)
    {
        return $query->whereHas('caseSuspects', function($q) use ($role) {
            $q->where('role_in_case', $role);
        });
    }

    // Helper methods
    public function isMainSuspect(): bool
    {
        return $this->caseSuspects()->where('role_in_case', 'pelaku_utama')->exists();
    }
    
    public function getLatestCase()
    {
        return $this->cases()->latest('incident_date')->first();
    }
    
    public function getCaseCount(): int
    {
        return $this->cases()->count();
    }
}
```

---

## 📊 **Database Schema Summary**

### **Current Status: 85% Complete**
- ✅ **Core Structure**: Excellent
- ✅ **Relationships**: Good (missing some)
- ✅ **Indexing**: Good
- ✅ **Data Types**: Appropriate
- ⚠️ **Model Relationships**: Needs improvement
- ⚠️ **Soft Deletes**: Missing
- ⚠️ **Validation**: Needs enhancement

### **Overall Assessment: GOOD with room for improvement**

Your database structure is well-designed and follows most best practices. The main issues are missing relationships in models and some missing features like soft deletes. With the recommended improvements, this will be an excellent database structure that follows Laravel and database best practices.
