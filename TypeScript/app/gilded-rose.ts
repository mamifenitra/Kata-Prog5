const CONJURED_PREFIX = 'Conjured';
export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

const AGED_BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';

const MIN_QUALITY = 0;
const MAX_QUALITY = 50;

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    for (const item of this.items) {
      this.updateItem(item);
    }
    return this.items;
  }

  private updateItem(item: Item) {
    if (item.name === SULFURAS) return;

    item.sellIn -= 1;
    const expired = item.sellIn < 0;

    switch (item.name) {
      case AGED_BRIE:
        this.changeQuality(item, expired ? 2 : 1);
        break;
      case BACKSTAGE:
        this.updateBackstage(item, expired);
        break;
      default:
        if (item.name.startsWith(CONJURED_PREFIX)) {
          this.changeQuality(item, expired ? -4 : -2);
        } else {
          this.changeQuality(item, expired ? -2 : -1);
        }
    }
  }

  private updateBackstage(item: Item, expired: boolean) {
    if (expired) {
      item.quality = MIN_QUALITY;
    } else if (item.sellIn < 5) {
      this.changeQuality(item, 3);
    } else if (item.sellIn < 10) {
      this.changeQuality(item, 2);
    } else {
      this.changeQuality(item, 1);
    }
  }

  private changeQuality(item: Item, delta: number) {
    item.quality = Math.min(MAX_QUALITY, Math.max(MIN_QUALITY, item.quality + delta));
  }
}