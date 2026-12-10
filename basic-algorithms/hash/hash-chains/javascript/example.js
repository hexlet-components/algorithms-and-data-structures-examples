import LinkedList from "./LinkedList.js";

let capitals = new Array(100);

const setCapital = (year, city) => {
  let index = year % capitals.length;
  if (typeof capitals[index] === "undefined") {
    capitals[index] = new LinkedList();
  }

  capitals[index].append({ key: year, value: city });
};

const getCapital = (year) => {
  let index = year % capitals.length;
  if (typeof capitals[index] === "undefined") {
    return undefined;
  }

  for (let node = capitals[index].head; node !== null; node = node.next) {
    const pair = node.value;
    if (pair.key === year) {
      return pair.value;
    }
  }

  return undefined;
};

setCapital(881, "Вена");
setCapital(1237, "Берлин");
setCapital(1323, "Вильнюс");
setCapital(1614, "Тирана");
setCapital(1167, "Копенгаген");
setCapital(963, "Люксембург");
setCapital(1067, "Минск");
setCapital(1191, "Дублин");
setCapital(1275, "Амстердам");
setCapital(752, "Ватикан");
setCapital(1786, "Рейкьявик");
setCapital(1200, "Варшава");
setCapital(1872, "Будапешт");
setCapital(856, "Мадрид");
setCapital(1147, "Москва");
console.log(getCapital(1167)); // Копенгаген
console.log(getCapital(1067)); // Минск
console.log(getCapital(1191)); // Дублин
console.log(getCapital(1999) ?? "none"); // none
