# Known Issues

## Critical

1. **Missing source assets**  
   Neither the `iahma/` PHP application nor `progretiontracker.sql` is present in the repository or agent workspace. Phase 1 audit and all subsequent modernization phases are blocked.  
   See [BLOCKER_MISSING_SOURCE.md](./BLOCKER_MISSING_SOURCE.md).

## Open (to reassess after source arrives)

- External login dependency `../../iahmatech.php` may be outside the provided folder.
- Legacy table/column spellings (`expanses`, `operato`, `progretion`) must remain for compatibility.
- Operator credential fields must not be auto-hashed until their workflow is confirmed.
- Historical data may prevent adding foreign keys; integrity report required first.
