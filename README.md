---
title: Untitled
author: mark
date: 2026-12-01T14:05:47Z
---

# CP3520 Term Project — Co-op Tracker

Schema, seed data and queries for the CP3520 database term project: a
co-op work-term tracking system.

## Schema

| Table | Holds | References |
|---|---|---|
| `Students` | students and their work-term status | — |
| `Employers` | co-op employers | — |
| `CoopCoordinators` | co-op office staff | — |
| `Positions` | job postings | `Employers` |
| `Applications` | student applications | `Students`, `Employers` |
| `WorkTerms` | placements | `Students`, `Positions` |

## SQL scripts

| File | Contents |
|---|---|
| `sql/CreateTables.sql` | DDL for the six tables, in dependency order |
| `sql/PopulateTables.sql` | seed rows for every table |
| `sql/Queries.sql` | answers to the query exercises |
| `sql/queryIdeas.md` | the exercise list: filters, joins, aggregates, subqueries, updates |

## Repository structure

```
.
├── .gitignore
├── README.md
├── deliverables
│   ├── CP3520ERDiagram.drawio
│   ├── CP3520ERDiagram.drawio.png
│   ├── CP3520ERDiagram.png
│   ├── relationalDiagram.md
│   └── relationalDiagram.pdf
└── sql
    ├── CreateTables.sql
    ├── PopulateTables.sql
    ├── Queries.sql
    └── queryIdeas.md
```

## Notes

- The tables are created in dependency order; `Students`, `Employers` and
  `CoopCoordinators` must exist before `Positions`, `Applications` and
  `WorkTerms`.

- Remove workTermStatus from Student - It doesn't really make sense here because students can have 
  multiple work terms and it is already recorded in WorkTerms

- Change employerID in Applications to positionID - This seems to be a mistake when writing the 
  orinigal table creation sql. It makes more sense to be positionID

- Add positionStatus to Positions - This is what the coordinator will change. Maybe also add a
  field for coordinatorID for the coordinator that approved / rejected the position.
