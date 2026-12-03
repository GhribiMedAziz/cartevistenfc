# Guide d'impression des cartes PVC

## 1. Dimensions et gabarit (format CR80)
- **Format final découpé** : **85,6 × 54 mm** (format carte bancaire standard ISO/IEC 7810 ID-1).
- **Fond perdu (Bleed)** : **3 mm** sur chaque bord → format du document de travail : **91,6 × 60 mm**.
- **Zone de sécurité** : gardez tous les textes, logos et le QR code à au moins **3 à 4 mm** à l'intérieur des bords finis.
- **Résolution** : **300 DPI** minimum (1082 × 709 px avec fond perdu).

## 2. Couleurs & CMYK (important)
Les écrans utilisent le mode **RVB (Hex)** (ex. pour MHIRSI ABRASIVES : `#3B1B8F` et `#FFF000`), alors que les imprimantes PVC utilisent le mode **CMYK (CMJN)**.
- **Demandez toujours à votre imprimeur les valeurs CMYK exactes (ou références Pantone) validées sur son profil colorimétrique**, car un jaune vif RVB (`#FFF000`) ou un violet profond (`#3B1B8F`) peuvent varier selon la presse PVC.
- Demandez un **BAT (Bon À Tirer) / carte échantillon** avant de lancer une série complète.

## 3. Intégration du QR Code au verso
1. Depuis l'espace entreprise, téléchargez l'archive **ZIP QR Codes** (`/admin/qr-codes/export-zip`).
2. Utilisez les fichiers du dossier **`svg/`** (format vectoriel, netteté parfaite à l'impression).
3. Règles de lisibilité :
   - Taille recommandée sur la carte : **18 × 18 mm** minimum (idéalement 20 × 20 mm).
   - Imprimez le QR code en **noir pur (`K=100%`)** sur **fond blanc** (ou zone claire) avec une marge blanche autour (*quiet zone*).
   - **Ne jamais imprimer un QR code clair sur fond sombre** : certains téléphones ne le détecteront pas.

## 4. Placement de la puce NFC
- Évitez de plier ou perforer la carte (porte-badge) : l'antenne NFC court le long du périmètre interne de la carte PVC.
- Mentionnez discrètement une icône sans-contact sur le recto ou le verso pour guider les interlocuteurs.
