# Recommendation rules

The migration inserts the SP2-ODR-004 rule as version 1 with its decision reference in place of a staff identity. It creates no accounts. recommendation_state has a single authoritative primary key value for the Hub scope. Its foreign key selects one recommendation_rules row. Versions with no activation time are pending. Activated versions outside the pointer are historical. Activation sets the original activation time and actor once. It never edits weights, proposal evidence or prior versions. The proposer and activator must be different for subsequent versions. Writers compare the expected current ID under lock and reject a stale change.

Each approved version currently permits exactly these integer weights. Altering weights needs a new owner decision, validation change, regression review and a fresh version. No database value can supply executable logic. No pointer, missing activation evidence, invalid weights or missing actor separation suppresses results. Operational recovery must preserve history and use a new reviewed version.

|Condition|Points|Explanation|
|---|---:|---|
|Any selected interest in the mapping|5 once|First actual match in canonical Phase 04 option order|
|Selected industry in the mapping|3 once|Current approved industry label|
|Featured|1 once|Featured application|

A product matching finance and training plus education and featured scores 9. The same product without matches scores 1 and can appear only in fallback. Zero is omitted. No percentages appear. Translatable reasons use actual matched labels. Full cards show every applicable condition and compact tiles use the first reason. Ties use ascending display order, UTF-8 lowercase name compared bytewise with strcmp, then numeric solution ID. Case-only ties reach ID. There is no locale collation, Unicode normalisation or random ordering.

See [management procedure](../operations/recommendation-rule-management.md) and [engine](recommendation-engine.md).
