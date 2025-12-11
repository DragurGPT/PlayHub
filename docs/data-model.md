# Datenmodell

## Entity-Relationship-Modell (textuelle Darstellung)
```
Nutzer --< UserRole >-- Rolle
Nutzer --< Freundschaft >-- Nutzer
Nutzer --< Review >-- Spiel
Nutzer --< Bibliothek >-- Spiel
Nutzer --< WarenkorbPosition >-- Spiel
Nutzer --< Bestellung --< Bestellposition >-- Spiel
Nutzer --< Zahlung
Nutzer --< Badge
Nutzer --< Spielzeit
Nutzer --< ReviewReport

Spiel --< Review
Spiel --< SpielKategorie >-- Kategorie
Spiel --< SpielTag >-- Tag
Spiel --< Promotion

Bestellung --< Zahlung
Review --< ReviewReport
Promocode --< WarenkorbPosition
```

## Relationales Modell
### Nutzer & Rollen
- **Users**(UserID PK, Email UNIQUE, PasswordHash, DisplayName, CreatedAt, Status)
- **Profiles**(UserID PK/FK→Users, AvatarUrl, Bio, Visibility, SocialLinks JSON)
- **Roles**(RoleID PK, Name UNIQUE, Description)
- **UserRoles**(UserID FK→Users, RoleID FK→Roles, PRIMARY KEY(UserID, RoleID))
- **Friendships**(FriendshipID PK, RequesterID FK→Users, AddresseeID FK→Users, Status, CreatedAt)
- **Badges**(BadgeID PK, Name, Description, IconUrl)
- **UserBadges**(UserID FK→Users, BadgeID FK→Badges, GrantedAt, PRIMARY KEY(UserID, BadgeID))

### Katalog
- **Games**(GameID PK, Title, Description, Developer, Publisher, ReleaseDate, AgeRating, Platforms, Languages, SystemRequirements, BasePrice, Currency, CreatedAt)
- **Categories**(CategoryID PK, Name UNIQUE)
- **Tags**(TagID PK, Name UNIQUE)
- **GameCategories**(GameID FK→Games, CategoryID FK→Categories, PRIMARY KEY(GameID, CategoryID))
- **GameTags**(GameID FK→Games, TagID FK→Tags, PRIMARY KEY(GameID, TagID))
- **Promotions**(PromotionID PK, GameID FK→Games, Name, DiscountPercent, StartsAt, EndsAt, Active BIT)

### Community
- **Reviews**(ReviewID PK, GameID FK→Games, UserID FK→Users, Rating INT, Title, Body, VerifiedPurchase BIT, Status, CreatedAt)
- **ReviewReports**(ReportID PK, ReviewID FK→Reviews, ReporterID FK→Users, Reason, Status, CreatedAt)

### Commerce
- **PromoCodes**(PromoCodeID PK, Code UNIQUE, Description, DiscountPercent, MaxUses, ExpiresAt, Active BIT)
- **Carts**(CartID PK, UserID FK→Users, CreatedAt)
- **CartItems**(CartItemID PK, CartID FK→Carts, GameID FK→Games, Quantity, AppliedPromoCodeID FK→PromoCodes NULL)
- **Orders**(OrderID PK, UserID FK→Users, CartID FK→Carts NULL, OrderNumber UNIQUE, TotalAmount, TaxAmount, Currency, Status, CreatedAt)
- **OrderItems**(OrderItemID PK, OrderID FK→Orders, GameID FK→Games, UnitPrice, Quantity, DiscountAmount)
- **Payments**(PaymentID PK, OrderID FK→Orders, Method, Amount, Currency, Status, TransactionRef, CreatedAt, Refunded BIT, RefundAmount)
- **Libraries**(LibraryID PK, UserID FK→Users, GameID FK→Games, PurchasedAt)
- **Playtimes**(PlaytimeID PK, UserID FK→Users, GameID FK→Games, MinutesPlayed, LastSessionAt)

## Hinweise
- Alle Fremdschlüssel ON DELETE NO ACTION, ON UPDATE CASCADE soweit sinnvoll.
- Geldbeträge als DECIMAL(10,2), Währung als CHAR(3) (EUR).
- Textfelder in Deutsch, keine Medien-Uploads (nur URLs als VARCHAR).
- JSON-Spalten nur für flexible SocialLinks (alternativ NVARCHAR(max)).
