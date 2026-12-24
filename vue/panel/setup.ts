import type { CoreBridge } from './global'
import en from './texts/en.json'
import fr from './texts/fr.json'

// The classes of UnoCSS found in the plugin
import 'virtual:uno.css'

/** Run once, when the admin panel opens, before any page of the plugin */
export function initPlugin({ i18n }: CoreBridge) {
  i18n.register({ en, fr })
}
