<template>
  <div class="p-8 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-purple-700 mb-8">Rapports & Statistiques</h1>
    <form class="flex flex-col md:flex-row gap-4 mb-8 items-end" @submit.prevent="fetchRapport">
      <div>
        <label class="block text-sm font-semibold mb-1">Mois</label>
        <input type="month" v-model="mois" class="border rounded px-3 py-2 w-48" />
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Localité</label>
        <select v-model="location_id" class="border rounded px-3 py-2 w-48">
          <option value="">Toutes</option>
          <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
        </select>
      </div>
      <button type="submit" class="bg-purple-700 text-white px-6 py-2 rounded font-semibold hover:bg-purple-800 transition">Afficher</button>
      <button v-if="rapport" type="button" @click="exportCSV" class="bg-green-600 text-white px-6 py-2 rounded font-semibold hover:bg-green-700 transition">Exporter CSV</button>
      <button v-if="rapport" type="button" @click="exportPDF" class="bg-red-600 text-white px-6 py-2 rounded font-semibold hover:bg-red-700 transition">Exporter PDF</button>
    </form>
    
    <div v-if="loading" class="text-center py-8 text-lg text-gray-700">Chargement du rapport...</div>
    
    <div v-else-if="rapport" class="space-y-6">
      <!-- Informations de la période -->
      <div class="bg-white rounded shadow p-6">
        <h2 class="text-lg font-bold mb-4 text-gray-900">
          Rapport du {{ moisLabel }} 
          <span v-if="rapport.periode.localite">- {{ rapport.periode.localite.name }}</span>
        </h2>
      </div>

      <!-- Statistiques générales -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Statistiques générales</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div class="bg-blue-50 p-4 rounded">
            <div class="text-2xl font-bold text-blue-600">{{ rapport.statistiques_generales.total_reservations }}</div>
            <div class="text-sm text-gray-600">Total réservations</div>
          </div>
          <div class="bg-green-50 p-4 rounded">
            <div class="text-2xl font-bold text-green-600">{{ rapport.statistiques_generales.revenus_total.toLocaleString() }} FCFA</div>
            <div class="text-sm text-gray-600">Revenus total</div>
          </div>
          <div class="bg-yellow-50 p-4 rounded">
            <div class="text-2xl font-bold text-yellow-600">{{ rapport.statistiques_generales.revenus_payes.toLocaleString() }} FCFA</div>
            <div class="text-sm text-gray-600">Revenus payés</div>
          </div>
          <div class="bg-purple-50 p-4 rounded">
            <div class="text-2xl font-bold text-purple-600">{{ rapport.statistiques_generales.total_terrains }}</div>
            <div class="text-sm text-gray-600">Total terrains</div>
          </div>
          <div class="bg-indigo-50 p-4 rounded">
            <div class="text-2xl font-bold text-indigo-600">{{ rapport.statistiques_generales.terrains_utilises }}</div>
            <div class="text-sm text-gray-600">Terrains utilisés</div>
          </div>
        </div>
      </div>

      <!-- Réservations par statut -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Réservations par statut</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-yellow-50 p-4 rounded">
            <div class="text-2xl font-bold text-yellow-600">{{ rapport.reservations_par_statut.en_attente }}</div>
            <div class="text-sm text-gray-600">En attente</div>
          </div>
          <div class="bg-blue-50 p-4 rounded">
            <div class="text-2xl font-bold text-blue-600">{{ rapport.reservations_par_statut.approuvees }}</div>
            <div class="text-sm text-gray-600">Approuvées</div>
          </div>
          <div class="bg-green-50 p-4 rounded">
            <div class="text-2xl font-bold text-green-600">{{ rapport.reservations_par_statut.payees }}</div>
            <div class="text-sm text-gray-600">Payées</div>
          </div>
          <div class="bg-purple-50 p-4 rounded">
            <div class="text-2xl font-bold text-purple-600">{{ rapport.reservations_par_statut.terminees }}</div>
            <div class="text-sm text-gray-600">Terminées</div>
          </div>
        </div>
      </div>

      <!-- Top terrains -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Top 5 des terrains par revenus</h3>
        <div class="space-y-2">
          <div v-for="terrain in rapport.top_terrains" :key="terrain.id" class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <span class="font-semibold">{{ terrain.name }}</span>
            <span class="text-green-600 font-bold">{{ terrain.reservations_sum_price?.toLocaleString() || 0 }} FCFA</span>
          </div>
        </div>
      </div>

      <!-- Statistiques par localité -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Statistiques par localité</h3>
        <div class="space-y-2">
          <div v-for="loc in rapport.statistiques_par_localite" :key="loc.id" class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <div>
              <span class="font-semibold">{{ loc.name }}</span>
              <span class="text-sm text-gray-500 ml-2">({{ loc.terrains_count }} terrains)</span>
            </div>
            <span class="text-green-600 font-bold">{{ loc.revenus?.toLocaleString() || 0 }} FCFA</span>
          </div>
        </div>
      </div>
    </div>
    
    <div v-else-if="error" class="text-red-600 mt-4">{{ error }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '@/plugins/axios';
import jsPDF from 'jspdf';
import logoFCS from '@/assets/images/Five_city_logo-modified_2.png';

const mois = ref('');
const location_id = ref('');
const locations = ref([]);
const rapport = ref(null);
const loading = ref(false);
const error = ref('');

const moisLabel = computed(() => {
  if (!mois.value) return 'tous les mois';
  const [y, m] = mois.value.split('-');
  return `${m}/${y}`;
});

const fetchLocations = async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
};

const fetchRapport = async () => {
  loading.value = true;
  error.value = '';
  rapport.value = null;
  try {
    const params = {};
    if (mois.value) params.mois = mois.value;
    if (location_id.value) params.location_id = location_id.value;
    const res = await api.get('/rapports', { params });
    rapport.value = res.data;
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors du chargement du rapport.";
  } finally {
    loading.value = false;
  }
};

const exportCSV = () => {
  if (!rapport.value) return;
  
  const rows = [
    ['Mois', 'Localité', 'Total Réservations', 'Revenus Total', 'Revenus Payés', 'Terrains Total', 'Terrains Utilisés'],
    [
      moisLabel.value,
      rapport.value.periode.localite ? rapport.value.periode.localite.name : 'Toutes',
      rapport.value.statistiques_generales.total_reservations,
      rapport.value.statistiques_generales.revenus_total,
      rapport.value.statistiques_generales.revenus_payes,
      rapport.value.statistiques_generales.total_terrains,
      rapport.value.statistiques_generales.terrains_utilises
    ]
  ];
  
  // Ajouter les réservations par statut
  rows.push([]);
  rows.push(['Réservations par statut']);
  rows.push(['En attente', rapport.value.reservations_par_statut.en_attente]);
  rows.push(['Approuvées', rapport.value.reservations_par_statut.approuvees]);
  rows.push(['Payées', rapport.value.reservations_par_statut.payees]);
  rows.push(['Terminées', rapport.value.reservations_par_statut.terminees]);
  
  // Ajouter les top terrains
  rows.push([]);
  rows.push(['Top terrains par revenus']);
  rapport.value.top_terrains.forEach(terrain => {
    rows.push([terrain.name, terrain.reservations_sum_price || 0]);
  });
  
  // Ajouter les statistiques par localité
  rows.push([]);
  rows.push(['Statistiques par localité']);
  rapport.value.statistiques_par_localite.forEach(loc => {
    rows.push([loc.name, loc.terrains_count, loc.revenus || 0]);
  });
  
  const csvContent = rows.map(e => e.join(",")).join("\n");
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.setAttribute('download', 'rapport_five_city_sports.csv');
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

const exportPDF = async () => {
  if (!rapport.value) return;
  
  const doc = new jsPDF();
  
  // Configuration des couleurs (même que les reçus)
  const primaryColor = [15, 23, 42]; // slate-900
  const accentColor = [249, 115, 22]; // orange-500
  const textColor = [51, 65, 85]; // slate-700
  const lightTextColor = [100, 116, 139]; // slate-500
  const successColor = [34, 197, 94]; // green-500
  const warningColor = [245, 158, 11]; // yellow-500
  const infoColor = [59, 130, 246]; // blue-500
  
  const pageWidth = doc.internal.pageSize.width;
  const margin = 20;
  const contentWidth = pageWidth - (2 * margin);
  let yPosition = 50;

  // Fonction helper pour ajouter du texte avec style
  const addText = (text, x, y, fontSize = 12, fontStyle = 'normal', color = textColor) => {
    doc.setFontSize(fontSize);
    doc.setFont('helvetica', fontStyle);
    doc.setTextColor(...color);
    doc.text(text, x, y);
  };

  // Fonction helper pour dessiner une ligne
  const drawLine = (x1, y1, x2, y2, color = accentColor) => {
    doc.setDrawColor(...color);
    doc.setLineWidth(0.5);
    doc.line(x1, y1, x2, y2);
  };

  // Fonction helper pour vérifier si on doit ajouter une nouvelle page
  const checkNewPage = (requiredSpace) => {
    const currentY = yPosition;
    const pageHeight = doc.internal.pageSize.height;
    if (currentY + requiredSpace > pageHeight - 40) {
      doc.addPage();
      yPosition = 30;
      return true;
    }
    return false;
  };

  // Header avec logo et titre (même style que les reçus)
  doc.setFillColor(...primaryColor);
  doc.rect(0, 0, 210, 40, 'F');

  // Charger et ajouter le logo (à gauche du titre)
  try {
    // Charger l'image en base64 (nécessite que le logo soit importé)
    const img = new window.Image();
    img.src = logoFCS;
    await new Promise((resolve) => { img.onload = resolve; });
    // Ajouter le logo (taille 24x24px)
    doc.addImage(img, 'PNG', 15, 8, 24, 24);
  } catch (e) {
    // Si le logo ne charge pas, on continue sans
    console.log('Logo non disponible');
  }

  // Logo (texte stylisé) - décalé pour laisser de la place au logo
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(24);
  doc.setFont('helvetica', 'bold');
  doc.text('FIVE CITY SPORTS', 45, 25);

  // Sous-titre
  doc.setFontSize(12);
  doc.setFont('helvetica', 'normal');
  doc.text('Rapport mensuel de gestion', 45, 35);
  
  // Titre principal
  doc.setTextColor(...accentColor);
  doc.setFontSize(20);
  doc.setFont('helvetica', 'bold');
  doc.text('RAPPORT MENSUEL', 20, 60);
  
  // Ligne de séparation
  drawLine(20, 65, 190, 65);

  // Informations de la période
  yPosition = 85;
  addText('Période du rapport :', margin, yPosition, 16, 'bold', textColor);
  yPosition += 20;
  addText(`Mois : ${moisLabel.value}`, margin + 10, yPosition, 14, 'normal', textColor);
  yPosition += 18;
  addText(`Localité : ${rapport.value.periode.localite ? rapport.value.periode.localite.name : 'Toutes'}`, margin + 10, yPosition, 14, 'normal', textColor);
  yPosition += 30;

  // Statistiques générales
  checkNewPage(80);
  addText('Statistiques Générales', margin, yPosition, 18, 'bold', accentColor);
  yPosition += 20;
  drawLine(margin, yPosition - 5, margin + contentWidth, yPosition - 5);
  yPosition += 15;

  const stats = [
    { label: 'Total Réservations', value: rapport.value.statistiques_generales.total_reservations, color: infoColor },
    { label: 'Revenus Total', value: `${rapport.value.statistiques_generales.revenus_total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')} FCFA`, color: successColor },
    { label: 'Revenus Payés', value: `${rapport.value.statistiques_generales.revenus_payes.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')} FCFA`, color: warningColor },
    { label: 'Total Terrains', value: rapport.value.statistiques_generales.total_terrains, color: accentColor },
    { label: 'Terrains Utilisés', value: rapport.value.statistiques_generales.terrains_utilises, color: infoColor }
  ];

  stats.forEach((stat, index) => {
    checkNewPage(25);
    const x = margin + (index % 2) * (contentWidth / 2);
    const y = yPosition + Math.floor(index / 2) * 30;
    
    // Label en gras
    addText(stat.label, x, y, 14, 'bold', [0, 0, 0]);
    // Valeur en gros et colorée (avec limite de largeur)
    const valueText = stat.value.toString();
    const maxWidth = contentWidth / 2 - 10; // Marge de sécurité
    if (doc.getTextWidth(valueText) > maxWidth) {
      // Réduire la taille de police si nécessaire
      let fontSize = 16;
      while (doc.getTextWidth(valueText) > maxWidth && fontSize > 10) {
        fontSize--;
        doc.setFontSize(fontSize);
      }
      addText(valueText, x, y + 15, fontSize, 'bold', stat.color);
      doc.setFontSize(12); // Remettre la taille par défaut
    } else {
      addText(valueText, x, y + 15, 16, 'bold', stat.color);
    }
  });

  yPosition += 80;

  // Réservations par statut
  checkNewPage(80);
  addText('Réservations par Statut', margin, yPosition, 18, 'bold', accentColor);
  yPosition += 20;
  drawLine(margin, yPosition - 5, margin + contentWidth, yPosition - 5);
  yPosition += 15;

  const statusStats = [
    { label: 'En Attente', value: rapport.value.reservations_par_statut.en_attente, color: warningColor },
    { label: 'Approuvées', value: rapport.value.reservations_par_statut.approuvees, color: infoColor },
    { label: 'Payées', value: rapport.value.reservations_par_statut.payees, color: successColor },
    { label: 'Terminées', value: rapport.value.reservations_par_statut.terminees, color: accentColor }
  ];

  statusStats.forEach((stat, index) => {
    checkNewPage(25);
    const x = margin + (index % 2) * (contentWidth / 2);
    const y = yPosition + Math.floor(index / 2) * 30;
    
    // Label en gras
    addText(stat.label, x, y, 14, 'bold', [0, 0, 0]);
    // Valeur en gros et colorée (avec limite de largeur)
    const valueText = stat.value.toString();
    const maxWidth = contentWidth / 2 - 10; // Marge de sécurité
    if (doc.getTextWidth(valueText) > maxWidth) {
      // Réduire la taille de police si nécessaire
      let fontSize = 16;
      while (doc.getTextWidth(valueText) > maxWidth && fontSize > 10) {
        fontSize--;
        doc.setFontSize(fontSize);
      }
      addText(valueText, x, y + 15, fontSize, 'bold', stat.color);
      doc.setFontSize(12); // Remettre la taille par défaut
    } else {
      addText(valueText, x, y + 15, 16, 'bold', stat.color);
    }
  });

  yPosition += 80;

  // Top terrains
  checkNewPage(100);
  addText('Top 5 Terrains par Revenus', margin, yPosition, 18, 'bold', accentColor);
  yPosition += 20;
  drawLine(margin, yPosition - 5, margin + contentWidth, yPosition - 5);
  yPosition += 15;

  rapport.value.top_terrains.forEach((terrain, index) => {
    checkNewPage(25);
    const y = yPosition + (index * 25);
    
    // Nom du terrain
    addText(`${index + 1}. ${terrain.name}`, margin, y, 14, 'bold', [0, 0, 0]);
    // Montant aligné à droite (avec limite de largeur)
    const amount = terrain.reservations_sum_price || 0;
    const amountText = `${amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')} FCFA`;
    const maxWidth = contentWidth - 50; // Espace pour le nom du terrain
    if (doc.getTextWidth(amountText) > maxWidth) {
      // Réduire la taille de police si nécessaire
      let fontSize = 16;
      while (doc.getTextWidth(amountText) > maxWidth && fontSize > 10) {
        fontSize--;
        doc.setFontSize(fontSize);
      }
      const amountWidth = doc.getTextWidth(amountText);
      addText(amountText, margin + contentWidth - amountWidth, y, fontSize, 'bold', successColor);
      doc.setFontSize(12); // Remettre la taille par défaut
    } else {
      const amountWidth = doc.getTextWidth(amountText);
      addText(amountText, margin + contentWidth - amountWidth, y, 16, 'bold', successColor);
    }
  });

  yPosition += 100;

  // Statistiques par localité
  checkNewPage(100);
  addText('Statistiques par Localité', margin, yPosition, 18, 'bold', accentColor);
  yPosition += 20;
  drawLine(margin, yPosition - 5, margin + contentWidth, yPosition - 5);
  yPosition += 15;

  rapport.value.statistiques_par_localite.forEach((loc, index) => {
    checkNewPage(25);
    const y = yPosition + (index * 25);
    
    // Nom de la localité
    addText(loc.name, margin, y, 14, 'bold', [0, 0, 0]);
    // Nombre de terrains
    addText(`${loc.terrains_count} terrains`, margin + 120, y, 13, 'normal', lightTextColor);
    // Montant aligné à droite (avec limite de largeur)
    const amount = loc.revenus || 0;
    const amountText = `${amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')} FCFA`;
    const maxWidth = contentWidth - 150; // Espace pour le nom et le nombre de terrains
    if (doc.getTextWidth(amountText) > maxWidth) {
      // Réduire la taille de police si nécessaire
      let fontSize = 16;
      while (doc.getTextWidth(amountText) > maxWidth && fontSize > 10) {
        fontSize--;
        doc.setFontSize(fontSize);
      }
      const amountWidth = doc.getTextWidth(amountText);
      addText(amountText, margin + contentWidth - amountWidth, y, fontSize, 'bold', successColor);
      doc.setFontSize(12); // Remettre la taille par défaut
    } else {
      const amountWidth = doc.getTextWidth(amountText);
      addText(amountText, margin + contentWidth - amountWidth, y, 16, 'bold', successColor);
    }
  });

  // Pied de page sur la dernière page
  const footerY = doc.internal.pageSize.height - 30;
  doc.setFillColor(...primaryColor);
  doc.rect(0, footerY, 210, 30, 'F');
  
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(10);
  doc.setFont('helvetica', 'normal');
  doc.text('FIVE CITY SPORTS - Rapport mensuel de gestion', 20, footerY + 10);
  doc.text('Document généré automatiquement', 20, footerY + 20);
  
  // Ligne de séparation en bas
  doc.setDrawColor(...accentColor);
  doc.setLineWidth(0.3);
  doc.line(20, footerY + 5, 190, footerY + 5);
  
  // Informations légales
  doc.setTextColor(...lightTextColor);
  doc.setFontSize(8);
  doc.text(`Rapport généré le ${new Date().toLocaleString('fr-FR')}`, 20, footerY + 25);

  doc.save('rapport_five_city_sports.pdf');
};

onMounted(fetchLocations);
</script> 