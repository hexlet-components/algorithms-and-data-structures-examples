let capitals = [];

capitals[Math.floor(881 / 20)] = "Вена";
capitals[Math.floor(1237 / 20)] = "Берлин";
capitals[Math.floor(1323 / 20)] = "Вильнюс";
capitals[Math.floor(1614 / 20)] = "Тирана";
capitals[Math.floor(1167 / 20)] = "Копенгаген";
capitals[Math.floor(963 / 20)] = "Люксембург";
capitals[Math.floor(1067 / 20)] = "Минск";
capitals[Math.floor(1191 / 20)] = "Дублин";
capitals[Math.floor(1275 / 20)] = "Амстердам";
capitals[Math.floor(752 / 20)] = "Ватикан";
capitals[Math.floor(1786 / 20)] = "Рейкьявик";
capitals[Math.floor(1200 / 20)] = "Варшава";
capitals[Math.floor(1872 / 20)] = "Будапешт";
capitals[Math.floor(856 / 20)] = "Мадрид";
capitals[Math.floor(1147 / 20)] = "Москва";

const getCity = (year) => capitals[Math.floor(year / 20)];

console.log(getCity(1191)); // Дублин
