// Configuration FedaPay
export const FEDAPAY_CONFIG = {
  // Clé publique de test - Remplacez par votre vraie clé en production
  PUBLIC_KEY: 'pk_live_UrSa18-OXQytTyWlgrQKNgk_', // Remplacez par votre clé publique FedaPay
  
  // Environnement (sandbox ou live)
  ENVIRONMENT: 'live', // Changez en 'live' pour la production
};

// Fonction pour obtenir la configuration selon l'environnement
export function getFedaPayConfig() {
  return {
    public_key: FEDAPAY_CONFIG.PUBLIC_KEY,
    environment: FEDAPAY_CONFIG.ENVIRONMENT
  };
} 