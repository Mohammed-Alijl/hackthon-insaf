> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Data model
Only Laravel defaults exist now. Keep the default users, password reset tokens, sessions, cache/locks, jobs/batches and failed jobs migrations. File sessions/cache and sync queues avoid using those infrastructure tables for case data. P0 requires no user-submitted records.

## Proposed portable schema
Every table below has `id bigint PK` and `created_at, updated_at timestamp?`. ? means nullable. U = unique index, I = ordinary index. All foreign keys indexed. varchar lengths in parentheses. Use UTC timestamps at persistence boundaries and convert to Asia/Gaza for display. Treat suggested retention as a proposal pending legal and operational approval.

|Table and priority|Purpose and remaining columns|Relations and indexes|Privacy and retention|
|---|---|---|---|
|users · default, future staff|Staff identity. name varchar(255), email varchar(255), email_verified_at timestamp?, password varchar(255), remember_token varchar(100)?|U email, optional actor in history|Hash passwords. Disable departing staff and review removal after audit obligations. No public registration.|
|reports · P1|Case or legal request. reference char(32), secret_hash varchar(255), retry_hash char(64), kind varchar(24), category varchar(40), description text, incident_date date?, urgency varchar(16), contact text?, safe_channel varchar(24), referral_consent_at timestamp?, status varchar(24), closed_at timestamp?, expires_at timestamp?|U reference, U retry_hash, I (status,created_at), I expires_at. Category is a stable JSON key. No user FK.|Encrypt description and contact. Minimize dates. Proposed review at closure and purge 30 days later subject to approved policy.|
|report_status_histories · P1 if transitions enabled|Audit trail. report_id bigint, actor_id bigint?, status varchar(24)|FK reports cascade, FK users set null, I (report_id,created_at)|No narrative or contact. Retain only with case.|
|incident_categories · future|Taxonomy. slug varchar(40), title varchar(120), active boolean|U slug, future reports.category → slug|Public labels. Retire referenced keys without reuse.|
|legal_articles · future|Reviewed education. slug varchar(80), category varchar(60), title varchar(200), body text, version integer, reviewed_at timestamp?, published_at timestamp?|U (slug,version), I (category,published_at). Public tree references slug.|No cases. Unpublish expired guidance, archive approved revisions.|
|protection_organizations · future|Verified listings. name varchar(180), type varchar(40), area varchar(100)?, public_contact text?, verified_at timestamp?, expires_at timestamp?|I (type,expires_at). Resolve by provider type.|Only consented service contacts. Hide expired/unverified records and remove revoked details.|
|detection_rules · future|Rule revisions. code varchar(60), version integer, definition json, approved_at timestamp?|U (code,version). Article keys inside JSON.|No pasted examples. Keep reviewed rollback versions.|
|decision_trees · future|Guided pathways. category varchar(40), version integer, definition json, approved_at timestamp?|U (category,version). Logical category and article keys.|No user answers. Archive reviewed versions.|
|community_alerts · future|Public advisory. title varchar(180), body text, published_at timestamp?, expires_at timestamp|I (published_at,expires_at). Standalone.|No identifiable incidents. Expire automatically and review for removal.|

Use Eloquent encrypted casts on text fields. Avoid database-specific enums or JSON queries. Reports have many status events. Commit initial status and report atomically if history exists. P0 and P1 public data remain versioned local JSON, including directory entries. [Tracking security](SECURITY_AND_PRIVACY.md).
