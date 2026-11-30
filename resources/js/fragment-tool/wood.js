/**
 * Wood view of the editor: same principle as the server wood render (WoodRenderer).
 * Each cell shows a piece of the photo of its essence, turned by a quarter turn, with a
 * slight brightness variation. Pieces are drawn once per essence (a few variants) and
 * picked per cell from its position, so a cell keeps its look while editing.
 */

/** A piece shows this share of the short side of the photo. */
const PIECE_SHARE = 0.2;

const BRIGHTNESS_VARIATION = 0.035;

const VARIANTS = 12;

/** Pieces are drawn at this size, then scaled down to the cell. */
const TILE_PX = 64;

export class WoodTiles {
    constructor(onLoad) {
        this.onLoad = onLoad;
        this.textures = [];
        this.tiles = new Map();
        this.loading = false;
    }

    /**
     * Photos of the palette [{id, url}]: they are loaded on the first load() call.
     */
    setTextures(textures) {
        this.textures = textures ?? [];
        this.tiles = new Map();
        this.loading = false;
    }

    load() {
        if (this.loading) {
            return;
        }
        this.loading = true;
        const textures = this.textures;
        for (const { id, url } of textures) {
            const image = new Image();
            image.addEventListener('load', () => {
                if (this.textures !== textures) {
                    return;
                }
                this.tiles.set(id, cutPieces(image, id));
                this.onLoad();
            });
            image.src = url;
        }
    }

    /**
     * Piece of the cell (row, col) for the essence id, or null when it has no photo (yet).
     */
    tile(id, row, col) {
        const pieces = this.tiles.get(id);
        return pieces ? pieces[cellHash(row, col) % pieces.length] : null;
    }
}

function cutPieces(image, id) {
    const random = seededRandom(id);
    const piece = Math.max(1, Math.floor(Math.min(image.naturalWidth, image.naturalHeight) * PIECE_SHARE));
    const pieces = [];

    for (let i = 0; i < VARIANTS; i++) {
        const canvas = document.createElement('canvas');
        canvas.width = TILE_PX;
        canvas.height = TILE_PX;
        const ctx = canvas.getContext('2d');
        const sx = Math.floor(random() * Math.max(0, image.naturalWidth - piece));
        const sy = Math.floor(random() * Math.max(0, image.naturalHeight - piece));

        ctx.translate(TILE_PX / 2, TILE_PX / 2);
        ctx.rotate((Math.floor(random() * 4) * Math.PI) / 2);
        ctx.drawImage(image, sx, sy, piece, piece, -TILE_PX / 2, -TILE_PX / 2, TILE_PX, TILE_PX);
        ctx.setTransform(1, 0, 0, 1, 0, 0);

        const variation = (random() * 2 - 1) * BRIGHTNESS_VARIATION;
        ctx.fillStyle = variation >= 0 ? `rgba(255, 255, 255, ${variation})` : `rgba(0, 0, 0, ${-variation})`;
        ctx.fillRect(0, 0, TILE_PX, TILE_PX);
        pieces.push(canvas);
    }

    return pieces;
}

function cellHash(row, col) {
    let hash = Math.imul(row + 1, 73856093) ^ Math.imul(col + 1, 19349663);
    hash = Math.imul(hash ^ (hash >>> 13), 1274126177);
    return (hash ^ (hash >>> 16)) >>> 0;
}

/** Deterministic random numbers (mulberry32), so the pieces are the same on every load. */
function seededRandom(seed) {
    let state = seed >>> 0;
    return () => {
        state = (state + 0x6d2b79f5) >>> 0;
        let t = state;
        t = Math.imul(t ^ (t >>> 15), t | 1);
        t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}
