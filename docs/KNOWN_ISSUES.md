# Known Issues

## Critical

1. **Incomplete source upload**  
   Layout/includes and assets were uploaded to `main`, but application PHP pages and `progretiontracker.sql` are still missing. Phase 1 audit remains blocked.  
   See [BLOCKER_MISSING_SOURCE.md](./BLOCKER_MISSING_SOURCE.md).

## Open (to reassess after source arrives)

- External login dependency `../../iahmatech.php` may be outside the provided folder.
- Legacy table/column spellings (`expanses`, `operato`, `progretion`) must remain for compatibility.
- Operator credential fields must not be auto-hashed until their workflow is confirmed.
- Historical data may prevent adding foreign keys; integrity report required first.
