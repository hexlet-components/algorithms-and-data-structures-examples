const backpack = (valuables, maxWeight) => {
  const seen = new Set();
  const result = { names: [], sumPrice: 0.0, sumWeight: 0 };

  const bruteforce = (sumPrice, sumWeight) => {
    let isLeaf = true;

    for (const val of valuables) {
      if (seen.has(val)) continue;
      if (val.weight + sumWeight > maxWeight) continue;

      isLeaf = false;
      seen.add(val);
      bruteforce(sumPrice + val.price, sumWeight + val.weight);
      seen.delete(val);
    }

    if (isLeaf && sumPrice >= result.sumPrice) {
      result.sumPrice = sumPrice;
      result.sumWeight = sumWeight;
      result.names = Array.from(seen).map((val) => val.name);
    }
  };

  bruteforce(0.0, 0.0);
  return result;
};

const valuables = [
  { name: "Корона", weight: 1.5, price: 150000 },
  { name: "Кувшинчик", weight: 4, price: 60000 },
  { name: "Кувшин", weight: 8, price: 80000 },
  { name: "Шкатулка", weight: 2, price: 40000 },
  { name: "Сундучок", weight: 8, price: 90000 },
  { name: "Сундук", weight: 12, price: 120000 },
  { name: "Диадема", weight: 1.2, price: 70000 },
  { name: "Горшок с монетами", weight: 3, price: 40000 },
  { name: "Сабля", weight: 8, price: 90000 },
  { name: "Скипетр", weight: 6, price: 30000 },
];

const decision = backpack(valuables, 20);
console.log(decision.names.join(","));
console.log(decision.sumPrice);
console.log(decision.sumWeight);
// {
//   names: [
//     'Сабля',
//     'Горшок с монетами',
//     'Диадема',
//     'Шкатулка',
//     'Кувшинчик',
//     'Корона'
//   ],
//   sumPrice: 450000,
//   sumWeight: 19.7
// }
