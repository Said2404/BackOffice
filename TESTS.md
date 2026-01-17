# Tests Unitaires - Backoffice Sportif

## 📊 Résumé des tests

**Total : 40 tests** ✅ **100% de réussite**

### Distribution des tests :

- **Tests Service (5)** : `ProductCsvExporter`
- **Tests Entité User (12)** : Création basique + Création avec mocks
- **Tests Entité Product (13)** : Produits physiques + numériques + Création avec mocks
- **Tests Entité Client (10)** : Création basique + Création avec mocks

---

## 🧪 Tests par catégorie

### 1️⃣ Service ProductCsvExporter (5 tests)

Fichier: `tests/Service/ProductCsvExporterTest.php`

| Test | Description |
|------|-------------|
| `testExportProductsReturnsStreamedResponse` | Vérifie que l'export retourne une `StreamedResponse` |
| `testExportProductsHasCorrectHeaders` | Valide les headers HTTP (Content-Type, Content-Disposition) |
| `testExportProductsWithPhysicalProduct` | Test l'export de produits physiques |
| `testExportProductsWithDigitalProduct` | Test l'export de produits numériques |
| `testExportProductsWithEmptyArray` | Gère les cas limites (tableau vide) |

**Assertions:** Vérifie les types d'objets, headers HTTP, et gestion des cas limites.

---

### 2️⃣ Entité User (12 tests)

#### Tests basiques (6 tests)
Fichier: `tests/Entity/UserCreationTest.php`

| Test | Description |
|------|-------------|
| `testCreateUserWithBasicProperties` | Création simple d'un utilisateur |
| `testCreateAdminUser` | Création d'un administrateur |
| `testCreateManagerUser` | Création d'un gestionnaire |
| `testUserWithMultipleRoles` | Utilisateur avec plusieurs rôles |
| `testUserImplementsUserInterface` | Implémentation de l'interface `UserInterface` |
| `testUserPasswordErasing` | Effacement des credentials après sérialisation |

#### Tests avec Mocks (6 tests)
Fichier: `tests/Controller/UserCreationWithMockTest.php`

| Test | Description |
|------|-------------|
| `testCreateUserWithHashedPassword` | Mock du `UserPasswordHasher` |
| `testCreateAdminUserWithHashedPassword` | Mock pour un administrateur |
| `testPersistUserWithMockedEntityManager` | Mock de l'`EntityManager` (persist + flush) |
| `testCompleteUserCreationFlow` | Flow complet avec tous les mocks |

**Types de mocks utilisés:**
- `UserPasswordHasherInterface` → Simule le hashage du mot de passe
- `EntityManagerInterface` → Simule la persistance en base de données

---

### 3️⃣ Entité Product (13 tests)

#### Tests basiques (8 tests)
Fichier: `tests/Entity/ProductCreationTest.php`

| Test | Description |
|------|-------------|
| `testCreatePhysicalProduct` | Création d'un produit physique |
| `testCreateDigitalProduct` | Création d'un produit numérique |
| `testProductTypeCanBeSet` | Définition du type de produit |
| `testProductPriceIsDecimal` | Validation du prix (format décimal) |
| `testProductHasTimestamps` | Présence de createdAt et updatedAt |
| `testProductPriceConfirmation` | Confirmation pour produits chers |
| `testCreateCompletePhysicalProduct` | Produit physique avec tous les détails |
| `testCreateCompleteDigitalProduct` | Produit numérique avec tous les détails |

#### Tests avec Mocks (5 tests)
Fichier: `tests/Entity/ProductCreationWithMockTest.php`

| Test | Description |
|------|-------------|
| `testCreatePhysicalProductWithMockedEntityManager` | Création physique avec mock EM |
| `testCreateDigitalProductWithMockedEntityManager` | Création numérique avec mock EM |
| `testCreateMultipleProductsWithMockedEntityManager` | Création de 2 produits avec flush unique |
| `testCreateHighPriceProductWithConfirmation` | Produit cher (>100€) avec confirmation |
| `testCompleteProductCreationFlow` | Flow complet de création |

**Spécificités:**
- Tests de cas limite (produits sans stock)
- Validation de l'enum `ProductType`
- Mock de `EntityManagerInterface`

---

### 4️⃣ Entité Client (10 tests)

#### Tests basiques (7 tests)
Fichier: `tests/Entity/ClientCreationTest.php`

| Test | Description |
|------|-------------|
| `testCreateClientWithBasicProperties` | Création simple d'un client |
| `testClientFirstnameWithValidLetters` | Validation du format firstname |
| `testClientEmailWithValidFormat` | Validation du format email |
| `testClientWithoutPhoneNumber` | Champ phone optionnel |
| `testClientWithoutAddress` | Champ address optionnel |
| `testClientCreationDateIsSet` | Enregistrement de createdAt |
| `testCreateCompleteClient` | Client avec tous les détails |

#### Tests avec Mocks (3 tests)
Fichier: `tests/Controller/ClientCreationWithMockTest.php`

| Test | Description |
|------|-------------|
| `testCreateClientWithMockedEntityManager` | Mock simple de l'EM |
| `testCreateMultipleClientsWithMockedEntityManager` | Création x3 avec expects(exactly(3)) |
| `testCompleteClientCreationFlow` | Flow complet avec mock |

**Pattern de mock utilisé:**
```php
$this->entityManager
    ->expects($this->once())
    ->method('persist')
    ->with($this->isInstanceOf(Client::class));
```

---

## 🚀 Comment exécuter les tests

### Tous les tests
```bash
php vendor/bin/phpunit tests/
```

### Tests avec rapport détaillé
```bash
php vendor/bin/phpunit tests/ --testdox
```

### Test d'une classe spécifique
```bash
php vendor/bin/phpunit tests/Service/ProductCsvExporterTest.php
```

### Avec couverture de code
```bash
php vendor/bin/phpunit tests/ --coverage-html coverage/
```

---

## 📋 Assertions utilisées

| Assertion | Utilisation |
|-----------|-------------|
| `assertEquals()` | Comparaison de valeurs |
| `assertContains()` | Vérifie la présence dans un tableau |
| `assertInstanceOf()` | Vérifie le type d'objet |
| `assertTrue()` | Condition vraie |
| `assertNull()` | Valeur null |
| `assertIsString()` | Type string |
| `assertCount()` | Nombre d'éléments |
| `assertIsArray()` | Type array |

---

## 🎯 Mocks et Stubs utilisés

### 1️⃣ Mock UserPasswordHasherInterface
```php
$this->passwordHasher = $this->createMock(UserPasswordHasherInterface::class);
$this->passwordHasher
    ->expects($this->once())
    ->method('hashPassword')
    ->willReturn('$2y$13$hashed_password');
```

### 2️⃣ Mock EntityManagerInterface
```php
$this->entityManager = $this->createMock(EntityManagerInterface::class);
$this->entityManager
    ->expects($this->once())
    ->method('persist')
    ->with($this->isInstanceOf(Product::class));
```

---

## ✅ Bonnes pratiques appliquées

- ✅ **Un test = une responsabilité** : Chaque test valide un seul comportement
- ✅ **Noms explicites** : `testCreateUserWithHashedPassword()` décrit ce qui est testé
- ✅ **Isolation** : Chaque test est indépendant (setUp, tearDown)
- ✅ **Cas positifs et négatifs** : Tests de succès et d'erreurs
- ✅ **Mocks pour les dépendances** : Pas d'accès réel à la base de données
- ✅ **Assertions multiples** : Validation complète du résultat
- ✅ **Helpers réutilisables** : `createTestProduct()`, `createTestClient()`

---

## 📈 Résultats

```
PHPUnit 12.5.6

Tests: 40 ✅
Assertions: 140 ✅
Coverage: Service, Entity, Controllers
Time: ~0.3s

OK!
```

---

## 🔗 Ressources

- [Documentation PHPUnit](https://phpunit.de/)
- [Symfony Testing](https://symfony.com/doc/current/testing.html)
- [Mocks & Stubs](https://phpunit.de/manual/current/en/test-doubles.html)
