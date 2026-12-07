import { Item, GildedRose } from '@/gilded-rose';

function update(name: string, sellIn: number, quality: number): Item {
  const shop = new GildedRose([new Item(name, sellIn, quality)]);
  return shop.updateQuality()[0];
}

const BACKSTAGE = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';

describe('Gilded Rose', () => {
  it('item normal : baisse de 1', () => {
    expect(update('foo', 5, 10)).toMatchObject({ sellIn: 4, quality: 9 });
  });
  it('item normal périmé : baisse de 2', () => {
    expect(update('foo', 0, 10)).toMatchObject({ sellIn: -1, quality: 8 });
  });
  it('qualité jamais négative', () => {
    expect(update('foo', 5, 0).quality).toBe(0);
  });
  it('Aged Brie gagne en qualité', () => {
    expect(update('Aged Brie', 5, 10).quality).toBe(11);
  });
  it('qualité jamais au-dessus de 50', () => {
    expect(update('Aged Brie', 5, 50).quality).toBe(50);
  });
  it('Sulfuras ne change pas', () => {
    expect(update(SULFURAS, 5, 80)).toMatchObject({ sellIn: 5, quality: 80 });
  });
  it('Backstage +1 à plus de 10 jours', () => {
    expect(update(BACKSTAGE, 11, 20).quality).toBe(21);
  });
  it('Backstage +2 à 10 jours', () => {
    expect(update(BACKSTAGE, 10, 20).quality).toBe(22);
  });
  it('Backstage +3 à 5 jours', () => {
    expect(update(BACKSTAGE, 5, 20).quality).toBe(23);
  });
  it('Backstage tombe à 0 après le concert', () => {
    expect(update(BACKSTAGE, 0, 20).quality).toBe(0);
  });
    it('Conjured baisse 2 fois plus vite', () => {
    expect(update('Conjured Mana Cake', 5, 10).quality).toBe(8);
  });
  it('Conjured périmé baisse de 4', () => {
    expect(update('Conjured Mana Cake', 0, 10).quality).toBe(6);
  });
  it('Conjured ne passe pas sous 0', () => {
    expect(update('Conjured Mana Cake', 5, 1).quality).toBe(0);
  });
});