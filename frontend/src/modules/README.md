# Feature modules
Mirrors the API modules in `api/app/Modules`. Each module owns `views/`, `components/`, `stores/`, `services/` and a `routes.ts`
exporting `appRoutes` (inside the app layout) and `publicRoutes`. `src/router` discovers every module's `routes.ts` automatically.
