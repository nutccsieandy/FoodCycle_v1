# FoodCycle 剩食公益媒合平台 PHP 版

## 技術
- PHP 8+
- MySQL / MariaDB
- Bootstrap 5
- Chart.js

## 安裝方式
1. 將 `foodcycle_php` 放到 XAMPP 的 `htdocs`。
2. 開啟 phpMyAdmin，匯入 `database.sql`。
3. 確認 `config/db.php` 的資料庫帳號密碼，預設為 root / 空密碼。
4. 瀏覽器開啟：`http://localhost/foodcycle_php/`

## 預設帳密
- admin / admin123
- store / store123
- bakery / bakery123
- charity / charity123
- volunteer / vol123

## 功能
- 多角色登入
- 店家食品上架、修改、下架、刪除（已有申請紀錄者不可永久刪除）
- 公益單位申請領取
- 店家核准/拒絕申請
- 志工接單與配送狀態更新
- ESG 救援重量與減碳估算
- RWD UI

## v3 更新
- 補上店家食品完整 CRUD。
- 食品列表增加「修改 / 下架 / 重新上架 / 刪除」操作。
- 已有申請紀錄的食品只能下架，避免刪除後破壞媒合稽核紀錄。
