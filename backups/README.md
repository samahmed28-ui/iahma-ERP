# Backups / Checkpoints

Before modifying application files, create a timestamped checkpoint here, for example:

```
backups/iahma-pre-modernization-YYYYMMDD-HHMMSS/
```

This directory is gitignored for content (except this README and `.gitkeep`) so production copies and dumps are not accidentally committed.

Never delete or overwrite the original `progretiontracker.sql` dump at the repository root.
