/**
 * Utilitaires pour l'intégration FedaPay
 */

/**
 * Convertit un montant en FCFA vers les centimes (requis par FedaPay)
 * @param {number} amountInFCFA - Montant en FCFA
 * @returns {number} Montant en centimes (nombre entier)
 */
export function convertToFedaPayAmount(amountInFCFA) {
  // FedaPay attend un montant en centimes (nombre entier)
  // 1 FCFA = 100 centimes
  return Math.round(amountInFCFA * 100);
}

/**
 * Convertit un montant en centimes (FedaPay) vers les FCFA
 * @param {number} amountInCents - Montant en centimes
 * @returns {number} Montant en FCFA
 */
export function convertFromFedaPayAmount(amountInCents) {
  // Convertir les centimes en FCFA
  return amountInCents / 100;
}

/**
 * Valide qu'un montant est valide pour FedaPay
 * @param {number} amount - Montant à valider
 * @returns {boolean} True si le montant est valide
 */
export function isValidFedaPayAmount(amount) {
  return typeof amount === 'number' && amount > 0 && Number.isInteger(amount);
}
