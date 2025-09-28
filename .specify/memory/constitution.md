<!--
Sync Impact Report:
- Version change: 1.0.0
- Modified principles:
  - [PRINCIPLE_1_NAME] -> I. Full-Stack Architecture
  - [PRINCIPLE_2_NAME] -> II. Component-Based Frontend
  - [PRINCIPLE_3_NAME] -> III. API-Driven Communication
  - [PRINCIPLE_4_NAME] -> IV. Test-Driven Development
  - [PRINCIPLE_5_NAME] -> V. Indicator-Centric Logic
- Added sections: None
- Removed sections: None
- Templates requiring updates:
  - ✅ .specify/templates/plan-template.md
  - ✅ .specify/templates/spec-template.md
  - ✅ .specify/templates/tasks-template.md
- Follow-up TODOs:
  - TODO(RATIFICATION_DATE): Set the initial ratification date.
-->
# Quantitative Trading Signal Indicator Constitution

## Core Principles

### I. Full-Stack Architecture
Development is strictly divided between the Laravel backend and the Framework7/Vue frontend. The backend is responsible for data processing, API provision, and business logic. The frontend is responsible for user interface, state management, and visualization.

### II. Component-Based Frontend
The frontend will be built using Vue 3 with Script Setup. State management will be handled by Pinia, and reusable logic will be encapsulated in Composables. Components should be small, focused, and independently testable.

### III. API-Driven Communication
All communication between the frontend and backend will occur via a well-defined RESTful API. The backend will expose JSON endpoints, and the frontend will consume them using a dedicated API service layer.

### IV. Test-Driven Development (NON-NEGOTIABLE)
TDD is mandatory. All new features, for both frontend and backend, must be accompanied by tests. Vitest will be used for the frontend, and PHPUnit for the backend. Code coverage should be monitored.

### V. Indicator-Centric Logic
The core logic of the application revolves around the accurate implementation of financial indicators. All indicator calculations must be thoroughly tested and validated against known sources. The implementation details in the project specification are the source of truth.

## Development Workflow

The development process will follow the Gitflow workflow. All new features will be developed in feature branches. Code reviews are mandatory before merging to the `develop` branch.

## Governance
This constitution is the supreme governing document for this project. Any deviation must be justified and approved by the project lead. Amendments to this constitution require a new version to be ratified.

**Version**: 1.0.0 | **Ratified**: TODO(RATIFICATION_DATE): Set the initial ratification date. | **Last Amended**: 2025-09-28
