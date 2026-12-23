# ES2019

## [`Object.fromEntries()`](https://developer.mozilla.org/ja/docs/Web/JavaScript/Reference/Global_Objects/Object/fromEntries)

`Object.entries()` などで配列化したオブジェクトを、再びオブジェクトに戻すときに便利なメソッド。配列のメソッドでフィルタリングや変換を行った後、最後にオブジェクトに戻すという処理が簡潔に記述できるようになった

```js
const data = [
    ['name', 'Alice'],
    ['email', 'hello@example.com'],
];

const user = Object.fromEntries(data);
console.log(user);  // { name: 'Alice', email: 'hello@example.com' }
```

## [`Array.flat()`](https://developer.mozilla.org/ja/docs/Web/JavaScript/Reference/Global_Objects/Array/flat)

- 配列を平坦化する
- すべてのサブ配列の要素を指定した深さで再帰的に結合した新しい配列を生成する

```js
console.log([0, 1, 2, [3, 4]].flat());
// [0, 1, 2, 3, 4]

console.log([[1,2], 3, [2, 5, [3,7]]].flat());
// [1, 2, 3, 2, 5, [3, 7]]

// 深さレベル指定
console.log([[1,2], 3, [2, 5, [3,7]]].flat(2));
// [1, 2, 3, 2, 5, 3, 7]
```

## [`Array.flatMap()`](https://developer.mozilla.org/ja/docs/Web/JavaScript/Reference/Global_Objects/Array/flatMap)

- `flatMap()` は `map()` の後に、深さ 1 の flat() を行うのと同じ
- `map()` と `flat()` の合成メソッド

### 実用例1. ネストした配列を展開

```js
const orders = [
    { id: 1, items: [{ name: 'りんご', price: 100 }, { name: 'みかん', price: 80 }] },
    { id: 2, items: [{ name: 'ぶどう', price: 300 }] },
    { id: 3, items: [] },
];

const allItems = orders.flatMap(order => order.items);

console.log(allItems);
// [{name:'りんご',...}, {name:'みかん',...}, {name:'ぶどう',...}]
```

親の情報を付与したい場合は、内側で `map()` する

```js
const rows = orders.flatMap(order =>
    order.items.map(item => ({ orderId: order.id, ...item }))
);

console.log(rows);
// [{orderId:1, name:'りんご', price:100}, ...]
```

### 実用例2. `filter` + `map` を1回で行う

```js
const users = [
    { name: '田中', email: 'tanaka@example.com' },
    { name: '佐藤', email: null },
    { name: '鈴木', email: 'suzuki@example.com' },
];

const emails = users.flatMap(user => (user.email ? [user.email.toLowerCase()] : []));

console.log(emails);
// ['tanaka@example.com', 'suzuki@example.com']
```

`filter().map()` と違い、配列を1回しか走査しないのが良い
