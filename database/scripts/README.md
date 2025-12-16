# Migrate Evacuation Area Facilities to Amenities

This script helps normalize the `evacuation_areas.facilities` free-form field into the normalized tables `amenities` and `evacuation_area_amenity`.

Prerequisites:
- Run the new migrations to create `amenities` and `evacuation_area_amenity` (see repository `database/migrations/`)
- Ensure your database credentials are present in `.env`

How to run:

1. Run Laravel migrations (creates `amenities` and `evacuation_area_amenity`):

```bash
# From the project root
php artisan migrate
```

2. Run the migration script (it will create amenity rows and pivot rows):

```bash
php -f database/scripts/migrate_evacuation_area_facilities_to_amenities.php
```

Note: The script attempts JSON parsing first (in case `facilities` contains JSON) and falls back to splitting CSV by `,`, `;`, or `|`. The script is idempotent and won't duplicate `amenities` or pivot rows if re-run.

After verification, you can drop the `evacuation_areas.facilities` column if you want, or keep it for backward compatibility.

Verification queries:

```sql
SELECT ea.id, ea.name, GROUP_CONCAT(am.name) AS normalized_amenities
FROM evacuation_areas ea
LEFT JOIN evacuation_area_amenity eaa ON eaa.evacuation_area_id = ea.id
LEFT JOIN amenities am ON am.id = eaa.amenity_id
GROUP BY ea.id;
```

If you need a script for CSV parsing or advanced mappings (matching existing `facilities` entries to `amenities` by name), open an issue or ask for a custom script.
