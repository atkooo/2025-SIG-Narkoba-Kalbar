# NarcWatch - SIG Narkoba Kalbar Dashboard

## Project Overview
A comprehensive drug case management system for West Kalimantan (Kalbar) police with dashboard interface showing all aspects of drug case tracking.

## Database Schema Implementation

### 1. Core Tables Created:

#### **Users Table** (Updated existing)
- `user_id` (PK, increment)
- `username`, `password`, `email`, `full_name`, `phone_number`
- `role` (admin, reporter)
- `active` (boolean)
- `created_at`, `updated_at`

#### **Cases Table**
- `case_id` (PK, increment)
- `case_number` (unique)
- `incident_date`, `district`, `regency`, `province`
- `status` (reported, investigation, closed)
- `reported_by`, `handled_by` (FK to users)
- `description`, timestamps

#### **Suspects Table**
- `suspect_id` (PK, increment)
- `full_name`, `alias`, `father_name`, `nationality`
- `date_of_birth`, `address`, `phone_number`
- `gender` (male, female)
- timestamps

#### **Case Suspects Junction Table**
- `case_suspect_id` (PK, increment)
- `case_id`, `suspect_id` (Foreign Keys)
- `role_in_case` (primary, accomplice)
- `arrest_date`, `arrest_location`, `notes`

#### **Drug Types Table**
- `drug_type_id` (PK, increment)
- `drug_name`, `category`, `unit`, `description`
- `active` (boolean)

#### **Evidence Table**
- `evidence_id` (PK, increment)
- `case_id`, `drug_type_id` (Foreign Keys)
- `quantity`, `description`, `storage_location`
- `collected_at`, `collected_by`, `status`

#### **Locations Table**
- `location_id` (PK, increment)
- `location_name`, `address`, `district`, `regency`, `province`
- `latitude`, `longitude`, `location_type`

#### **Case Locations Junction Table**
- `case_location_id` (PK, increment)
- `case_id`, `location_id` (Foreign Keys)
- `location_role`, `description`

#### **Reports Table**
- `report_id` (PK, increment)
- `case_id`, `reporter_id` (Foreign Keys)
- `report_type`, `report_content`, `attachment`
- `submitted_at`, `status`, `approved_by`, `approved_at`, `admin_notes`

#### **Case Status Logs Table**
- `log_id` (PK, increment)
- `case_id`, `changed_by` (Foreign Keys)
- `old_status`, `new_status`, `changed_at`, `reason_for_change`

## Dashboard Features Implemented

### 1. **Statistics Overview Cards**
- Total Cases: 156
- Resolved Cases: 89
- Suspects: 234
- Under Investigation: 67

### 2. **Tab-Based Navigation System**
Six main tabs with dummy data examples:

#### **📋 Cases Tab**
- Case listing with filtering
- Status tracking (Reported → Investigation → Closed)
- Quick actions: View, Edit, Generate PDF
- Sample data: KLS-2025-001, KLS-2025-002, KLS-2025-003

#### **👤 Suspects Tab**
- Suspect management
- Profile information
- Case assignment tracking
- Sample data: Budi Santoso, Siti Aminah

#### **📄 Reports Tab**
- Report submission system
- Approval workflow
- Attachment support
- Sample data: RPT-2025-001, RPT-2025-002

#### **📦 Evidence Tab**
- Evidence tracking
- Storage location management
- Drug type classification
- Sample data: EVD-2025-001, EVD-2025-002

#### **📍 Locations Tab**
- TKP (Tempat Kejadian Perkara) locations
- Warehouse locations
- Court locations
- Prison locations
- Coordinate tracking

#### **💊 Drug Types Tab**
- Comprehensive drug classification
- Pre-defined types:
  - Heroin (Narkotika Golongan I)
  - Marijuana (Narkotika Golongan I)
  - Sabu-sabu (Psikotropika Golongan I)
  - Ekstasi (Psikotropika Golongan I)
  - Kokain (Narkotika Golongan I)
  - Morphine (Narkotika Golongan I)

### 3. **Activity Panel**
- Recent activity timeline
- System notifications
- Quick statistics

### 4. **Map Integration**
- Geographic visualization of locations
- Case density mapping
- Interactive features

## Technical Implementation

### Models Created:
- `Case.php` - Main case entity with relationships
- `Suspect.php` - Suspect information
- `CaseSuspect.php` - Junction table model
- `DrugType.php` - Drug classification
- `Evidence.php` - Evidence tracking
- `Location.php` - Location management
- `CaseLocation.php` - Case-location junction
- `Report.php` - Report management
- `CaseStatusLog.php` - Audit trail

### Controllers Created:
- `CasesController.php` - CRUD operations for cases
- `ReportsController.php` - Report management and approval

### Database Migrations:
- All 9 tables with proper foreign key relationships
- Data seeder for drug types
- Timestamp tracking for audit trails

### UI Components:
- Bootstrap-based responsive design
- Font Awesome icons
- Color-coded status badges
- Interactive tab navigation
- Data tables with sorting/filtering

## Development Status

✅ **Completed:**
- Database schema design
- Model relationships
- Dashboard layout with tabs
- Statistics overview
- Dummy data examples
- Basic CRUD controllers
- Database migrations

🚧 **In Progress:**
- Route definitions
- Complete view implementations
- Advanced filtering

🔮 **Future Enhancements:**
- Real-time notifications
- Advanced reporting
- Mobile optimization
- Export functionality
- API integration

## Next Steps

1. Complete route definitions for all CRUD operations
2. Implement remaining controller methods
3. Create detailed views for each module
4. Add form validation and error handling
5. Implement search and filtering
6. Add data export capabilities
7. Performance optimization
8. User role management
9. Audit logging system

## Project Structure Benefits

### 🎯 **Clear Organization**
- Modular design with distinct entities
- Proper separation of concerns
- Scalable architecture

### 🔍 **Comprehensive Tracking**
- Complete case lifecycle management
- Suspect relationship mapping
- Evidence chain of custody
- Location-based case visualization

### 📊 **Data Insights**
- Statistical dashboards
- Trend analysis capabilities
- Performance metrics
- Resource allocation insights

### 🛡️ **Security & Compliance**
- User role management
- Activity logging
- Data integrity constraints
- Audit trail maintenance

This foundation provides a solid base for building a comprehensive drug case management system with clear structure and future expansion capabilities.
