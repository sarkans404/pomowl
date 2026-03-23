import { Config, RouteParam, Router } from 'ziggy-js';

declare global {
    var route: Router;
}

declare module '@vue/runtime-core' {
    interface ComponentCustomProperties {
        route: Router;
    }
}
