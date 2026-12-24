import type {
  Api,
  BridgeHelpers,
  BridgeI18n,
  BridgeRouter,
  BridgeStores,
  SharedData,
} from '@creopse/utils/types'

export interface CoreBridge {
  sharedData: SharedData
  api: Api
  i18n: BridgeI18n
  router: BridgeRouter
  helpers: BridgeHelpers
  stores: BridgeStores
}

declare global {
  interface Window {
    // Use useCoreBridge() instead: it knows the plugin, and so its texts
    __creopse__: CoreBridge
  }
}
