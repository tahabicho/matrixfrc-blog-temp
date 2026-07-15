#!/usr/bin/env node

/**
 * Script d'optimisation des images
 * Convertit images en WebP et applique compression
 * Usage: node scripts/optimize-images.js
 */

const imagemin = require('imagemin');
const imageminMozjpeg = require('imagemin-mozjpeg');
const imageminPngquant = require('imagemin-pngquant');
const imageminWebp = require('imagemin-webp');
const fs = require('fs');
const path = require('path');

const imageDir = path.join(__dirname, '../photos');

async function optimizeImages() {
    console.log('🖼️  Optimisation des images en cours...\n');

    try {
        // Créer dossier output si n'existe pas
        if (!fs.existsSync(`${imageDir}/optimized`)) {
            fs.mkdirSync(`${imageDir}/optimized`, { recursive: true });
        }

        // Optimiser JPEG et PNG
        console.log('📦 Compression JPEG & PNG...');
        await imagemin([`${imageDir}/**/*.{jpg,jpeg,png}`], {
            destination: `${imageDir}/optimized`,
            plugins: [
                imageminMozjpeg({ quality: 85 }),
                imageminPngquant({
                    quality: [0.6, 0.8],
                    strip: true
                })
            ]
        });
        console.log('✅ JPEG & PNG optimisés\n');

        // Convertir en WebP
        console.log('🔄 Conversion en WebP...');
        await imagemin([`${imageDir}/**/*.{jpg,jpeg,png}`], {
            destination: `${imageDir}/optimized`,
            plugins: [
                imageminWebp({ quality: 75 })
            ]
        });
        console.log('✅ WebP créés\n');

        // Statistiques
        const files = fs.readdirSync(`${imageDir}/optimized`);
        console.log(`📊 Résultat: ${files.length} fichiers optimisés`);
        console.log('💾 Dossier: photos/optimized/\n');

        console.log('✨ Optimisation terminée!');
        process.exit(0);

    } catch (error) {
        console.error('❌ Erreur:', error.message);
        process.exit(1);
    }
}

optimizeImages();
