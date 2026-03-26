# Blueprint: ReportesNoc

## Overview
A full-stack Laravel application for managing NOC (Network Operations Center) reports, including regional reports and incident tracking.

## Project Details
- **Framework:** Laravel
- **Admin Panel:** Filament
- **Database:** MySQL/MariaDB
- **Key Features:** Regional reports (Valencia, Tierralta, San Pedro), incident management, TV channel failure tracking.

## Current Plan: Add Consumption Fields to Valencia [DONE]
Add `valencia_consumo_cirion` and `valencia_consumo_ofinet` fields to the Valencia report section.

### Steps
1. Create a migration to add the fields. [DONE]
2. Update the `ReportRegional` model. [DONE]
3. Update the `ReportRegionalResource` Filament resource. [DONE]
4. Run migrations. [PENDING - Instructions provided to user]
