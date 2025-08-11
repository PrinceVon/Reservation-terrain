/**
 * Utilitaires pour les logs FedaPay
 */

// Variable pour activer/désactiver les logs
let FEDAPAY_LOGS_ENABLED = true;

/**
 * Active ou désactive les logs FedaPay
 * @param {boolean} enabled - True pour activer, false pour désactiver
 */
export function setFedaPayLogsEnabled(enabled) {
  FEDAPAY_LOGS_ENABLED = enabled;
  console.log(`🔧 Logs FedaPay ${enabled ? 'activés' : 'désactivés'}`);
}

/**
 * Vérifie si les logs FedaPay sont activés
 * @returns {boolean} True si les logs sont activés
 */
export function areFedaPayLogsEnabled() {
  return FEDAPAY_LOGS_ENABLED;
}

/**
 * Log FedaPay avec vérification d'activation
 * @param {string} message - Message à logger
 * @param {...any} args - Arguments supplémentaires
 */
export function fedapayLog(message, ...args) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log(message, ...args);
  }
}

/**
 * Log FedaPay avec vérification d'activation (groupe)
 * @param {string} label - Label du groupe
 * @param {Function} callback - Fonction contenant les logs du groupe
 */
export function fedapayLogGroup(label, callback) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.group(label);
    callback();
    console.groupEnd();
  }
}

/**
 * Log d'erreur FedaPay (toujours affiché)
 * @param {string} message - Message d'erreur
 * @param {...any} args - Arguments supplémentaires
 */
export function fedapayError(message, ...args) {
  // Les erreurs sont toujours affichées
  console.error(message, ...args);
}

/**
 * Log de succès FedaPay
 * @param {string} message - Message de succès
 * @param {...any} args - Arguments supplémentaires
 */
export function fedapaySuccess(message, ...args) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log(`✅ ${message}`, ...args);
  }
}

/**
 * Log d'information FedaPay
 * @param {string} message - Message d'information
 * @param {...any} args - Arguments supplémentaires
 */
export function fedapayInfo(message, ...args) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log(`ℹ️ ${message}`, ...args);
  }
}

/**
 * Log de configuration FedaPay
 * @param {string} message - Message de configuration
 * @param {...any} args - Arguments supplémentaires
 */
export function fedapayConfig(message, ...args) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log(`⚙️ ${message}`, ...args);
  }
}

/**
 * Log de conversion de montant FedaPay
 * @param {number} amountFCFA - Montant en FCFA
 * @param {number} amountCents - Montant en centimes
 */
export function fedapayAmountConversion(amountFCFA, amountCents) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log('🔄 Conversion FCFA → Centimes:');
    console.log('   • Montant FCFA:', amountFCFA);
    console.log('   • Montant Centimes:', amountCents);
    console.log('   • Formule: Math.round(', amountFCFA, '× 100)');
  }
}

/**
 * Log de configuration complète FedaPay
 * @param {Object} config - Configuration FedaPay
 */
export function fedapayFullConfig(config) {
  if (FEDAPAY_LOGS_ENABLED) {
    console.log('⚙️ Configuration complète FedaPay:');
    console.log('   • Public Key:', config.public_key);
    console.log('   • Environment:', config.environment);
    console.log('   • Montant (centimes):', config.transaction?.amount);
    console.log('   • Devise:', config.transaction?.currency);
    console.log('   • Description:', config.transaction?.description);
    console.log('   • Client Email:', config.customer?.email);
    console.log('   • Client Prénom:', config.customer?.firstname);
    console.log('   • Client Nom:', config.customer?.lastname);
  }
}

// Exposer la fonction de contrôle dans la console pour les développeurs
if (typeof window !== 'undefined') {
  window.fedapayLogs = {
    enable: () => setFedaPayLogsEnabled(true),
    disable: () => setFedaPayLogsEnabled(false),
    status: () => console.log(`Logs FedaPay: ${FEDAPAY_LOGS_ENABLED ? 'activés' : 'désactivés'}`),
    help: () => console.log(`
🔧 Contrôle des logs FedaPay:
• fedapayLogs.enable() - Active les logs
• fedapayLogs.disable() - Désactive les logs  
• fedapayLogs.status() - Affiche le statut
• fedapayLogs.help() - Affiche cette aide
    `)
  };
  
  // Afficher l'aide au chargement
  console.log('🔧 Logs FedaPay disponibles: tapez fedapayLogs.help() pour plus d\'info');
}
