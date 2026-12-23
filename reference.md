# Reference
## Brands
<details><summary><code>$client-&gt;brands-&gt;list($request) -> ?BrandList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->list(
    new ListBrandsRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$limit:** `?int` — Max 100, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;brands-&gt;create($request) -> ?CreateBrandResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Creates a brand and its profile on the plan named in `plan` (required). When scrapeWebsite is true, AI extraction runs asynchronously against websiteUrl; poll GET /brands/{clientId}/extraction for progress. Subject to your plan's brand limit.

**Required scope:** `brands:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->create(
    new CreateBrand([
        'name' => 'Acme Supply Co.',
        'plan' => BrandPlan::WhiteGloveTrial->value,
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$name:** `string` — Brand name
    
</dd>
</dl>

<dl>
<dd>

**$plan:** `string` — What the brand is created on. Required. white_glove_trial: not billed, on a timed Base trial (the whole service, no card, for the organization's trial length; refused for a Shopify-billed organization). white_glove: the Base plan, the managed service, billed on its add-on. figma_only: the Figma plugin add-on. An add-on plan is charged to the payment method on file; with none on file the brand waits on the billing page in the app until one is added.
    
</dd>
</dl>

<dl>
<dd>

**$trialBrief:** `?string` — Accepted for older clients and ignored: what the trial works on is set in the brand setup.
    
</dd>
</dl>

<dl>
<dd>

**$websiteUrl:** `?string` — Brand website. Required if scrapeWebsite is true.
    
</dd>
</dl>

<dl>
<dd>

**$scrapeWebsite:** `?bool` — Run AI brand extraction against websiteUrl (colors, fonts, logo, voice, nav links). Runs asynchronously; poll GET /brands/{clientId}/extraction for progress. Defaults to true when websiteUrl is supplied.
    
</dd>
</dl>

<dl>
<dd>

**$profile:** `?BrandProfileInput` — Brand profile fields to set immediately. Applied after creation, so anything you supply here wins over a concurrent extraction only if extraction has not finished yet -- supply these with scrapeWebsite false for deterministic results.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;brands-&gt;get($clientId) -> ?BrandResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->get(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;brands-&gt;update($clientId, $request) -> ?BrandResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Only the fields you send are changed. writingStyleGuidelines, socialLinks and socialIcons are merged rather than replaced, so a partial update keeps the sub-fields and platforms you did not name.

**Required scope:** `brands:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->update(
    'clientId',
    new UpdateBrandsRequest([
        'body' => new BrandProfileInput([]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$request:** `BrandProfileInput` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;brands-&gt;extractionStatus($clientId) -> ?BrandExtraction</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->extractionStatus(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;brands-&gt;triggerExtraction($clientId, $request) -> ?BrandExtraction</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Queues an AI extraction pass against the brand website and returns immediately. Re-running overwrites extracted fields; values you set explicitly may be replaced.

**Required scope:** `brands:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->brands->triggerExtraction(
    'clientId',
    new TriggerExtraction([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$websiteUrl:** `?string` — Website to extract from. Defaults to the brand website already on file.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Knowledge
<details><summary><code>$client-&gt;knowledge-&gt;list($clientId, $request) -> ?KnowledgeEntryList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->knowledge->list(
    'clientId',
    new ListKnowledgeRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$status:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$type:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$search:** `?string` — Matches the statement text
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 200, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;knowledge-&gt;create($clientId, $request) -> ?KnowledgeEntryResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The entry is active immediately and used on the next design, like one added in the app.

**Required scope:** `brands:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->knowledge->create(
    'clientId',
    new KnowledgeEntryCreate([
        'type' => KnowledgeEntryCreateType::Fact->value,
        'statement' => 'statement',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$type:** `string` — What kind of statement this is: fact, rule, preference, claim, audience, value_prop, or dont (something the brand never says or does).
    
</dd>
</dl>

<dl>
<dd>

**$statement:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$tags:** `?array` 
    
</dd>
</dl>

<dl>
<dd>

**$channels:** `?array` — Channels the entry applies to. ['*'] (the default) means every channel; otherwise e.g. ['email'].
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;knowledge-&gt;get($clientId, $entryId) -> ?KnowledgeEntryResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->knowledge->get(
    'clientId',
    'entryId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$entryId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;knowledge-&gt;delete($clientId, $entryId) -> ?DeletedKnowledgeEntryResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `brands:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->knowledge->delete(
    'clientId',
    'entryId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$entryId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;knowledge-&gt;update($clientId, $entryId, $request) -> ?KnowledgeEntryResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Only the fields you send are changed. tags and channels replace the existing lists.

**Required scope:** `brands:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->knowledge->update(
    'clientId',
    'entryId',
    new KnowledgeEntryUpdate([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$entryId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$type:** `?string` — What kind of statement this is: fact, rule, preference, claim, audience, value_prop, or dont (something the brand never says or does).
    
</dd>
</dl>

<dl>
<dd>

**$statement:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$tags:** `?array` — Replaces the tag list.
    
</dd>
</dl>

<dl>
<dd>

**$channels:** `?array` — Replaces the channel list. Channels the entry applies to. ['*'] (the default) means every channel; otherwise e.g. ['email'].
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Products
<details><summary><code>$client-&gt;products-&gt;list($clientId, $request) -> ?ProductList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Without q, returns the catalog newest-first. With q, runs semantic search over the catalog falling back to keyword matching, ranked by relevance.

**Required scope:** `products:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->products->list(
    'clientId',
    new ListProductsRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$q:** `?string` — Search query. Omit to list the whole catalog.
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 250, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` — Ignored when q is present
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;products-&gt;upsert($clientId, $request) -> ?ProductResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Upserts on externalId. If this brand also has a connected storefront integration, that sync writes the same rows and may overwrite these values on its next run.

**Required scope:** `products:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->products->upsert(
    'clientId',
    new UpsertProductsRequest([
        'body' => new ProductInput([
            'externalId' => 'sku-tee-blue',
            'title' => 'Organic Cotton Tee',
        ]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$request:** `ProductInput` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;products-&gt;get($clientId, $productId) -> ?ProductResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `products:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->products->get(
    'clientId',
    'productId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$productId:** `string` — nexmail product id, or your externalId
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;products-&gt;delete($clientId, $productId) -> ?DeletedProductResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Soft-deletes by archiving. A storefront sync that still lists the product will restore it on its next run.

**Required scope:** `products:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->products->delete(
    'clientId',
    'productId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$productId:** `string` — nexmail product id, or your externalId
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;products-&gt;bulkUpsert($clientId, $request) -> ?BulkProductUpsertResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Upserts many products in one call, matching on externalId. Items are independent: one bad item is reported in results and does not roll back the others.

**Required scope:** `products:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->products->bulkUpsert(
    'clientId',
    new BulkProductUpsert([
        'products' => [
            new ProductInput([
                'externalId' => 'sku-tee-blue',
                'title' => 'Organic Cotton Tee',
            ]),
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$products:** `array` — Products to upsert. Max 500 per request.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Templates
<details><summary><code>$client-&gt;templates-&gt;list($clientId, $request) -> ?TemplateList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `templates:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->list(
    'clientId',
    new ListTemplatesRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 100, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;templates-&gt;generate($clientId, $request) -> ?GenerationStartedResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Opens a production ticket from your brief and returns its id immediately. An alias of POST /v1/public/brands/{clientId}/tickets, which is the same call under the name that describes it: production starts straight away, a NexMail lead reviews the result and publishes it to you, and the ticket.* webhooks announce each move. templateId in the response is always null here, because a commission has no document until one is built and published to you; the ticket reports it as soon as there is one. generationId is kept as a correlation id and now carries the ticket id, so an integration matching webhooks on it still works. Commissioned work is covered by the brand Base or White Glove plan rather than by the monthly email allowance, and a brand may have ten open tickets (queued, in production or in review) at once.

**Required scope:** `templates:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->generate(
    'clientId',
    new GenerateTemplate([
        'prompt' => 'prompt',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$prompt:** `string` — Design brief for the email. This is what a designer works from, so specifics earn their place: the offer, the audience, the products, the tone, anything that has to appear and anything that must not. There is no conversation on this endpoint -- a question we cannot answer from the brief and the brand becomes a note on the ticket. At most 20,000 characters including the subject, preview text and product ids, which are added to it; a longer brief is refused with 400 and never cut.
    
</dd>
</dl>

<dl>
<dd>

**$name:** `?string` — Short label for the commission, as it appears on our queue and in notifications. Omit and one is taken from the opening line of the prompt. It names the work rather than the finished design, which is named as it is built.
    
</dd>
</dl>

<dl>
<dd>

**$subject:** `?string` — Subject line you want on the finished email. Carried into the brief as an instruction rather than written onto a draft up front, because nothing exists to write it onto until the work is built.
    
</dd>
</dl>

<dl>
<dd>

**$previewText:** `?string` — Inbox preview text you want on the finished email. Same handling as subject.
    
</dd>
</dl>

<dl>
<dd>

**$creativeMode:** `?string` — Accepted and ignored. Design ambition and the live-text against screenshot mix are now decided by the producer from the brand's package and the brief, which is more than this request carries, so a mode set here would override a better-informed choice. Ask for what you want in the prompt instead.
    
</dd>
</dl>

<dl>
<dd>

**$attachedProductIds:** `?array` — Product variant ids to feature as imagery and merge data. These are the variant ids from the products endpoints, not product ids -- a variant is what carries the price and the image the email renders. Ids that do not belong to this brand are rejected.
    
</dd>
</dl>

<dl>
<dd>

**$onUnresolved:** `?string` — Accepted and ignored. It chose between building around an unresolvable reference and ending the turn with a question, and neither happens now: the brief goes to a producer, and anything that cannot be settled from it and the brand package is raised on the ticket rather than ending the work. Watch blocked and blockedReason on the ticket for that. Passing attachedProductIds still avoids the situation entirely.
    
</dd>
</dl>

<dl>
<dd>

**$externalId:** `?string` — Your own id for this commission, unique per brand. Send it and a retry is safe: a commission with an externalId this brand already has returns that ticket instead of opening another, whatever its state, and the rest of the body is ignored. Look a ticket up by it with GET /v1/public/brands/{clientId}/tickets?externalId=.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;templates-&gt;get($clientId, $templateId) -> ?TemplateResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Includes the compiled HTML when the template has been compiled.

**Required scope:** `templates:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->get(
    'clientId',
    'templateId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;templates-&gt;delete($clientId, $templateId) -> ?DeletedTemplateResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Removes the design from My Emails and from this API. It is archived rather than erased, the same as deleting it in the app. A design whose ticket is still open or scheduled answers 409: cancel the ticket instead, which archives the design with it when it was never exported. A scheduled ticket can be cancelled once its campaign is stopped in your sending platform, which returns the ticket to review on its own; a design kept by that cancel can then be archived here.

**Required scope:** `templates:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->delete(
    'clientId',
    'templateId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;templates-&gt;runPreflight($clientId, $templateId) -> ?PreflightResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Validates a template before sending: links, images, unsubscribe, merge tags, accessibility and more.

**Required scope:** `templates:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->runPreflight(
    'clientId',
    'templateId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;templates-&gt;edit($clientId, $templateId, $request) -> ?GenerationStartedResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Opens a revision round on the commission this template was produced for: the design goes back into production and comes back to you changed. An alias of POST /v1/public/brands/{clientId}/tickets/{ticketId}/revisions, resolved by looking up the ticket behind the template, so it carries that endpoint's rules -- only valid while the ticket is waiting on your review. Rounds are unlimited. A template that was not commissioned through the service has no round to open and answers 400. The prompt is the whole instruction: the other request fields are accepted and ignored, and each says so.

**Required scope:** `templates:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->templates->edit(
    'clientId',
    'templateId',
    new EditTemplate([
        'prompt' => 'prompt',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$prompt:** `string` — What should change about the design, in plain language. Name the target explicitly ("the hero headline", "the second product block"). This is the whole instruction: it opens a revision round on the commission the design came from, so anything you want changed belongs in this text rather than in the fields below.
    
</dd>
</dl>

<dl>
<dd>

**$name:** `?string` — Accepted and ignored. A revision round carries one instruction; ask for the rename in the prompt.
    
</dd>
</dl>

<dl>
<dd>

**$subject:** `?string` — Accepted and ignored. Ask for the subject you want in the prompt.
    
</dd>
</dl>

<dl>
<dd>

**$previewText:** `?string` — Accepted and ignored. Same as subject.
    
</dd>
</dl>

<dl>
<dd>

**$attachedProductIds:** `?array` — Accepted and ignored, and no longer checked against your catalog -- a value that decides nothing should not be able to fail the request. Name the product you want in the prompt. When the change is large enough to be new work, commission it at POST /v1/public/brands/{clientId}/tickets, where attachedProductIds is read.
    
</dd>
</dl>

<dl>
<dd>

**$onUnresolved:** `?string` — Accepted and ignored. Same as on generation.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Tickets
<details><summary><code>$client-&gt;tickets-&gt;list($clientId, $request) -> ?TicketList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Every ticket for this brand, newest first, whatever its state. Ordered by creation so an offset walk is stable while work moves underneath it.

**Required scope:** `templates:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->list(
    'clientId',
    new ListTicketsRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 100, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>

<dl>
<dd>

**$externalId:** `?string` — Only the ticket commissioned with this externalId
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;create($clientId, $request) -> ?TicketCreatedResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Opens a production ticket from a brief and returns its id immediately. Production starts straight away; a NexMail lead reviews the result and publishes it to you, and the ticket.* webhooks announce each move. Email and section tickets can be commissioned here. Name, subject and preview text are optional: supply them to control them, omit them and they are written for you. Send abTest to have the email go out as an A/B test, which needs an email platform that can run one and a contracted engagement. Commissioned work is covered by the brand Base or White Glove plan rather than by the monthly email allowance, and a brand may have ten open tickets (queued, in production or in review) at once.

**Required scope:** `templates:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->create(
    'clientId',
    new CreateTicket([
        'prompt' => 'prompt',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$prompt:** `string` — What to make, in your own words. This is the brief a designer works from, so specifics earn their place: the offer, the audience, the products, the tone, anything that has to appear and anything that must not. There is no conversation on this endpoint -- a question we cannot answer from the brief and the brand becomes a note on the ticket. At most 20,000 characters including the subject, preview text and product ids, which are added to it; a longer brief is refused with 400 and never cut.
    
</dd>
</dl>

<dl>
<dd>

**$type:** `?string` — What to produce. `email` is a whole campaign email; `section` is one reusable block for the brand library and needs sectionCategory.
    
</dd>
</dl>

<dl>
<dd>

**$title:** `?string` — Short label for the ticket, as it appears on the queue and in notifications. Omit and one is taken from the opening line of the prompt.
    
</dd>
</dl>

<dl>
<dd>

**$subject:** `?string` — Subject line you want on the finished email. Carried into the brief as an instruction rather than written onto the design up front, because nothing exists to write it onto until the work is built.
    
</dd>
</dl>

<dl>
<dd>

**$previewText:** `?string` — Inbox preview text you want on the finished email. Same handling as subject.
    
</dd>
</dl>

<dl>
<dd>

**$attachedProductIds:** `?array` — Product variant ids to feature. These are the variant ids from the products endpoints, not product ids -- a variant is what carries the price and the image. Ids that do not belong to this brand are rejected rather than dropped.
    
</dd>
</dl>

<dl>
<dd>

**$sectionCategory:** `?string` — Which section a `section` ticket produces. Required there, ignored on every other type.
    
</dd>
</dl>

<dl>
<dd>

**$dueAt:** `?DateTime` — When you need it by, as an ISO 8601 timestamp. Omit and a date is derived from the engagement's working calendar. This is a request, not a guarantee: it sets the internal commitment the queue is ordered by.
    
</dd>
</dl>

<dl>
<dd>

**$abTest:** `?TicketAbTestRequest` — Run this send as an A/B test. Refused on a brand whose email platform cannot send an A/B campaign, and on a brand whose managed work is free rather than contracted; both come back as 400 with the reason. Only an email ticket can be a test.
    
</dd>
</dl>

<dl>
<dd>

**$externalId:** `?string` — Your own id for this commission, unique per brand. Send it and a retry is safe: a commission with an externalId this brand already has returns that ticket instead of opening another, whatever its state, and the rest of the body is ignored. Look a ticket up by it with GET /tickets?externalId=.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;get($clientId, $ticketId) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The state of one commission. `templateId` is null until a lead publishes the design, and a non-null value is the signal that GET /templates/{templateId} will answer for it. On an A/B test, `abTest` describes what is being tested and `variants` lists the versions you can fetch, under the same rule.

**Required scope:** `templates:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->get(
    'clientId',
    'ticketId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;update($clientId, $ticketId, $request) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Moves the send date (and optionally the time) of an email that carries one. The same rules as the nexmail calendar apply: a date in the past is refused, and a date inside the production lead time is accepted. For a ticket already `scheduled` in your sending platform, `moveAtPlatform` says whether the campaign there moves too; without it the request answers 409 so you can ask. Moving the campaign is supported for Klaviyo; other platforms answer 409 and the time is changed there by hand. A ticket that has been sent, delivered or cancelled cannot be moved.

**Required scope:** `templates:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->update(
    'clientId',
    'ticketId',
    new TicketUpdate([
        'sendDate' => '2026-11-24',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$sendDate:** `string` — The new send date, `YYYY-MM-DD`, in the brand's time zone.
    
</dd>
</dl>

<dl>
<dd>

**$sendTime:** `?string` — Local send time, `HH:mm`. Omitted keeps the current time.
    
</dd>
</dl>

<dl>
<dd>

**$confirmRush:** `?bool` — Deprecated and ignored. A date inside the production lead time is always accepted; the field is still read so existing callers do not fail validation.
    
</dd>
</dl>

<dl>
<dd>

**$moveAtPlatform:** `?bool` — For a ticket already `scheduled` in your sending platform: `true` moves the campaign there to the new time too, `false` moves only the nexmail date. Omitted on a scheduled ticket, the request answers 409 with reason `WG_PLATFORM_MOVE_DECISION_REQUIRED`. If the platform refuses the new time, everything is left as it was (502, `WG_PLATFORM_MOVE_FAILED`).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;requestRevision($clientId, $ticketId, $request) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Opens a revision round: the design goes back into production and comes back to you changed. Only valid while the ticket is `in_review` -- a ticket in any other state answers 409, because there is nothing you have been shown to revise. Rounds are unlimited. To influence work that is still being built, use direction instead.

**Required scope:** `templates:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->requestRevision(
    'clientId',
    'ticketId',
    new TicketRevision([
        'prompt' => 'prompt',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$prompt:** `string` — What should change about the design you were shown, in plain language. Name the target explicitly ("the hero headline", "the second product block").
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;steer($clientId, $ticketId, $request) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Pushes a note into the live production session and restarts it against the note. This is not a revision round: nothing counts against your allowance, no round opens, and it applies to work still being built rather than to a design you have been shown. Use it to correct or add to the brief while the ticket is `queued` or `in_production`; any other status answers 409, and once the design reaches you, revisions is the endpoint that applies.

**Required scope:** `templates:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->steer(
    'clientId',
    'ticketId',
    new TicketDirection([
        'note' => 'note',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$note:** `string` — A note for whoever is building this right now. Not a revision round -- see the endpoint description for the difference.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;approve($clientId, $ticketId) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Says yes to the design you have been shown: open comment threads are closed, the approval is recorded, and the design is released. Where the ticket carries a send date and the brand has auto-scheduling on, releasing it pushes the campaign to your ESP and the ticket becomes `scheduled`. An email commissioned through this API carries no send date, so there is nothing to schedule: approval hands the design over and the ticket becomes `delivered`, which also frees its place under the open-ticket limit. Scheduling it is a separate act on your side. Only valid while the ticket is `in_review`; anything else answers 409.

**Required scope:** `templates:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->approve(
    'clientId',
    'ticketId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;tickets-&gt;cancel($clientId, $ticketId, $request) -> ?TicketResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Cancels a ticket at any point before it is scheduled, sent or delivered, frees its open-ticket slot, and removes it from the calendar. By default the design is also archived out of My Emails when it has never been exported or used elsewhere; pass `archiveTemplate: false` to keep it, or `true` to answer 400 rather than keep it. Cancelling an already cancelled ticket is a no-op. Sent or delivered work answers 400. A `scheduled` ticket answers 400 while its campaign is still scheduled in your sending platform; we never unschedule it there for you. Once you stop the campaign there, the ticket returns to `in_review` on its own and can be cancelled. A design that went to your platform counts as exported, so cancelling keeps it rather than archiving it.

**Required scope:** `templates:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->tickets->cancel(
    'clientId',
    'ticketId',
    new TicketCancel([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$ticketId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$reason:** `?string` — Why it is being called off. Recorded on the ticket for our team.
    
</dd>
</dl>

<dl>
<dd>

**$archiveTemplate:** `?bool` — Archive the design out of My Emails. Unset archives it when it has never been exported or used elsewhere and keeps it otherwise; true answers 400 if it cannot be archived; false keeps it.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Media
<details><summary><code>$client-&gt;media-&gt;list($clientId, $request) -> ?MediaList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `media:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->media->list(
    'clientId',
    new ListMediaRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$category:** `?string` — e.g. product, lifestyle, logo
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 200, default 60
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;media-&gt;import($clientId, $request) -> ?MediaResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Fetches the image server-side and stores it in the brand media library. The URL must be publicly reachable.

**Required scope:** `media:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->media->import(
    'clientId',
    new ImportMedia([
        'url' => 'https://cdn.example.com/hero.jpg',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$url:** `string` — Publicly reachable URL of the image to import. Fetched server-side.
    
</dd>
</dl>

<dl>
<dd>

**$title:** `?string` — Display title for the asset
    
</dd>
</dl>

<dl>
<dd>

**$category:** `?string` — Library category, e.g. product, lifestyle, logo. Defaults to lifestyle.
    
</dd>
</dl>

<dl>
<dd>

**$tags:** `?array` — Tags to attach
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Esp
<details><summary><code>$client-&gt;esp-&gt;integrations($clientId) -> ?EspIntegrationsResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `esp:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->integrations(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;audiences($clientId, $request) -> ?EspAudiencesResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `esp:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->audiences(
    'clientId',
    new AudiencesEspRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$espProvider:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$search:** `?string` — Filter audiences by name. Matches across the whole account, not just one page.
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Maximum audiences to return (default 200, max 500).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;exports($clientId, $request) -> ?EspExportList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Use this to decide whether to update an existing ESP template or create a new one.

**Required scope:** `esp:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->exports(
    'clientId',
    new ExportsEspRequest([
        'templateId' => [
            'templateId',
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `?string` — Repeat the parameter for each template: ?templateId=a&templateId=b
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;exportTemplate($clientId, $request) -> ?EspExportResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Compiles the template server-side at request time, so the export always reflects the current version.

**Required scope:** `esp:export`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->exportTemplate(
    'clientId',
    new EspExportTemplate([
        'templateId' => 'templateId',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` — nexmail template id to export
    
</dd>
</dl>

<dl>
<dd>

**$espProvider:** `?string` — Target provider. Omit to use the first connected ESP.
    
</dd>
</dl>

<dl>
<dd>

**$mode:** `?string` — 'update' patches the previously-exported ESP template in place; 'create_new' creates a fresh one.
    
</dd>
</dl>

<dl>
<dd>

**$editorType:** `?string` — 'code' ships static HTML; 'hybrid' makes live sections drag-and-drop editable where the ESP supports it. Defaults to 'hybrid', which Klaviyo receives as its native drag-and-drop blocks. Downgraded to 'code' only when the template has no editable region.
    
</dd>
</dl>

<dl>
<dd>

**$forceExport:** `?bool` — Re-export even if already exported
    
</dd>
</dl>

<dl>
<dd>

**$complianceFooter:** `?string` — When 'auto', a minimal unsubscribe footer is appended if the template has no working unsubscribe link, instead of rejecting the export.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;createCampaign($clientId, $request) -> ?EspCampaignResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Syncs the template into the ESP first, so calling export-template beforehand is unnecessary. Creates a draft unless publishAfterCreate is true, which additionally requires the esp:send scope.

**Required scope:** `esp:export`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->createCampaign(
    'clientId',
    new EspCreateCampaign([
        'templateId' => 'templateId',
        'subject' => 'subject',
        'fromName' => 'fromName',
        'fromEmail' => 'fromEmail',
        'includeAudienceIds' => [
            'includeAudienceIds',
        ],
        'sendTimeOption' => EspCreateCampaignSendTimeOption::Scheduled->value,
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` — nexmail template id to build the campaign from
    
</dd>
</dl>

<dl>
<dd>

**$espProvider:** `?string` — Target provider. Omit to use the first connected ESP.
    
</dd>
</dl>

<dl>
<dd>

**$subject:** `string` — Subject line
    
</dd>
</dl>

<dl>
<dd>

**$previewText:** `?string` — Inbox preview text
    
</dd>
</dl>

<dl>
<dd>

**$fromName:** `string` — Sender name shown to recipients
    
</dd>
</dl>

<dl>
<dd>

**$fromEmail:** `string` — Sender address; must be verified in the ESP
    
</dd>
</dl>

<dl>
<dd>

**$replyTo:** `?string` — Reply-to address, defaults to fromEmail
    
</dd>
</dl>

<dl>
<dd>

**$includeAudienceIds:** `array` — Audience ids to send to
    
</dd>
</dl>

<dl>
<dd>

**$excludeAudienceIds:** `?array` — Audience ids to exclude
    
</dd>
</dl>

<dl>
<dd>

**$sendTimeOption:** `string` — Rejected when the provider does not advertise the option.
    
</dd>
</dl>

<dl>
<dd>

**$scheduledAt:** `?string` — ISO 8601; required for 'scheduled' and 'throttled'
    
</dd>
</dl>

<dl>
<dd>

**$throttlePercentage:** `?float` — Recipients released per hour for 'throttled'
    
</dd>
</dl>

<dl>
<dd>

**$campaignName:** `?string` — Campaign name in the ESP, defaults to the subject
    
</dd>
</dl>

<dl>
<dd>

**$publishAfterCreate:** `?bool` — Release the campaign. Requires the esp:send scope. With sendTimeOption 'send_now' this delivers to the audience immediately and cannot be undone. Leave false to create a draft.
    
</dd>
</dl>

<dl>
<dd>

**$useSmartSending:** `?bool` — Skip recipients emailed within the ESP smart-sending window
    
</dd>
</dl>

<dl>
<dd>

**$editorType:** `?string` — How the campaign's template opens in the ESP. Defaults to 'hybrid', which Klaviyo receives as its native drag-and-drop blocks. Downgraded to 'code' only when the template has no editable region.
    
</dd>
</dl>

<dl>
<dd>

**$complianceFooter:** `?string` — When 'auto', appends a minimal unsubscribe footer if the template has none
    
</dd>
</dl>

<dl>
<dd>

**$campaignFormat:** `?string` — 'omnichannel' creates a multi-channel campaign (Klaviyo omnichannel) the brand can add SMS or push messages to in the ESP. Only for providers whose capabilities.campaign.supportsOmnichannel is true (else 400 OMNICHANNEL_UNSUPPORTED). Always creates a new campaign, left as a draft unless publishAfterCreate is set.
    
</dd>
</dl>

<dl>
<dd>

**$audiencePaths:** `?array` — Omnichannel only, at most 10. Each path is its own audience and gets its own copy of the email; includeAudienceIds may then be empty. When absent, one path is built from includeAudienceIds / excludeAudienceIds. Not combinable with an A/B test (400 OMNICHANNEL_AB_UNSUPPORTED).
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;senders($clientId) -> ?EspSendersResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The brand's default sender first, then its saved senders, most recently used first. Pass one's fromName and fromEmail when creating a campaign; a new sender is saved to the brand when used.

**Required scope:** `esp:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->senders(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;omnichannelDrafts($clientId, $request) -> ?EspOmnichannelDraftsResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

nexmail-made omnichannel campaigns that are still drafts, newest first, with their email paths.

**Required scope:** `esp:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->omnichannelDrafts(
    'clientId',
    new OmnichannelDraftsEspRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$espProvider:** `?string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;esp-&gt;addOmnichannelPath($clientId, $espCampaignId, $request) -> ?EspAddOmnichannelPathResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Adds one email with its own audience to a nexmail-made omnichannel campaign that is still a draft. Never schedules or sends; 409 OMNICHANNEL_NOT_DRAFT once the campaign has left draft.

**Required scope:** `esp:export`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->esp->addOmnichannelPath(
    'clientId',
    'espCampaignId',
    new EspAddOmnichannelPath([
        'templateId' => 'templateId',
        'includeAudienceIds' => [
            'includeAudienceIds',
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$espCampaignId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$espProvider:** `?string` — ESP provider. If omitted, uses the first connected ESP.
    
</dd>
</dl>

<dl>
<dd>

**$templateId:** `string` — nexmail template for this email
    
</dd>
</dl>

<dl>
<dd>

**$name:** `?string` — Path label in the ESP; defaults to the template's name
    
</dd>
</dl>

<dl>
<dd>

**$subject:** `?string` — Defaults to the template's subject line
    
</dd>
</dl>

<dl>
<dd>

**$previewText:** `?string` — Defaults to the template's preview text
    
</dd>
</dl>

<dl>
<dd>

**$includeAudienceIds:** `array` — Audience IDs this email sends to
    
</dd>
</dl>

<dl>
<dd>

**$excludeAudienceIds:** `?array` 
    
</dd>
</dl>

<dl>
<dd>

**$editorType:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$complianceFooter:** `?string` — When 'auto', a minimal live unsubscribe footer is appended if the template has none, instead of rejecting with NO_UNSUBSCRIBE_LINK.
    
</dd>
</dl>

<dl>
<dd>

**$mode:** `?string` — How the template sync treats a copy already in the ESP: 'update' (default) edits it in place, 'create_new' adds another.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Webhooks
<details><summary><code>$client-&gt;webhooks-&gt;list() -> ?WebhookEndpointList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Signing secrets are never included; rotate one to obtain its value again.

**Required scope:** `webhooks:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->list();
```
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;create($request) -> ?WebhookEndpointWithSecretResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Returns the signing secret once. Store it: it is not retrievable afterwards, only replaceable via secret rotation.

**Required scope:** `webhooks:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->create(
    new CreateWebhook([
        'url' => 'https://example.com/hooks/nexmail',
        'enabledEvents' => [
            CreateWebhookEnabledEventsItem::EmailGenerated->value,
            CreateWebhookEnabledEventsItem::BrandExtractionCompleted->value,
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$url:** `string` — Destination URL. Must be https.
    
</dd>
</dl>

<dl>
<dd>

**$enabledEvents:** `array` — Event types to deliver. At least one.
    
</dd>
</dl>

<dl>
<dd>

**$clientId:** `?string` — Restrict delivery to a single brand. Omit to receive events for every brand.
    
</dd>
</dl>

<dl>
<dd>

**$description:** `?string` — Free-text label to help you tell endpoints apart
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;get($webhookId) -> ?WebhookEndpointResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

**Required scope:** `webhooks:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->get(
    'webhookId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;delete($webhookId) -> ?DeletedWebhookResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Deletes its delivery history too. Deliveries still in retry are abandoned.

**Required scope:** `webhooks:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->delete(
    'webhookId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;update($webhookId, $request) -> ?WebhookEndpointResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Only the fields you send are changed. Setting status back to active also clears the failure counter, so a re-enabled endpoint gets a full retry budget.

**Required scope:** `webhooks:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->update(
    'webhookId',
    new UpdateWebhook([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$url:** `?string` — Destination URL. Must be https.
    
</dd>
</dl>

<dl>
<dd>

**$enabledEvents:** `?array` 
    
</dd>
</dl>

<dl>
<dd>

**$description:** `?string` — Free-text label
    
</dd>
</dl>

<dl>
<dd>

**$status:** `?string` — Set to active to resume delivery on an auto-disabled endpoint.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;rotateSecret($webhookId) -> ?WebhookEndpointWithSecretResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Issues a new secret and returns it once. The previous secret stops verifying immediately, so deploy the new one before rotating if you cannot tolerate rejected deliveries.

**Required scope:** `webhooks:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->rotateSecret(
    'webhookId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;listDeliveries($webhookId, $request) -> ?WebhookDeliveryList</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Newest first. Use this to diagnose why an endpoint stopped receiving events: it records the response status, the error and the retry schedule for each attempt.

**Required scope:** `webhooks:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->listDeliveries(
    'webhookId',
    new ListDeliveriesWebhooksRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` — Max 100, default 50
    
</dd>
</dl>

<dl>
<dd>

**$offset:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;webhooks-&gt;sendTestDelivery($webhookId, $request) -> ?SendTestDeliveryResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Queues one delivery to this endpoint immediately, regardless of what it is subscribed to, so you can verify signature checking before wiring up real events. Payload data is synthetic.

**Required scope:** `webhooks:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->webhooks->sendTestDelivery(
    'webhookId',
    new SendTestDelivery([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$webhookId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$eventType:** `?string` — Event type to send. Defaults to ping. Sending a real type delivers a payload with placeholder data, so use it to exercise your routing rather than your business logic.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Users
<details><summary><code>$client-&gt;users-&gt;saveBatch($clientId, $request) -> ?UsersBatchResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

For bringing your users over. Each is saved as in PUT /users/{userId}, and one that cannot be does not stop the others: it has an error in the answer.

**Required scope:** `profiles:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->users->saveBatch(
    'clientId',
    new UsersBatchInput([
        'users' => [
            new UserBatchItem([
                'userId' => 'userId',
            ]),
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$users:** `array` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;users-&gt;get($clientId, $userId) -> ?UserResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The person with this user ID: their address and the phones they are signed in on, with whether a push would show on each. GET /profiles/{profileId} has the rest.

**Required scope:** `profiles:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->users->get(
    'clientId',
    'userId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$userId:** `string` — Your own ID for this person
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;users-&gt;save($clientId, $userId, $request) -> ?SavedUserResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Stores what your server knows about the person with this user ID; a field you leave out is left as it is, and properties merge into the existing ones. A new user ID with an email joins the person who has that address, unless that person already has another user ID. Optional: signing in from your app, and sending with a userId and an email, create the user too. It never changes email consent.

**Required scope:** `profiles:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->users->save(
    'clientId',
    'userId',
    new UserInput([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$userId:** `string` — Your own ID for this person
    
</dd>
</dl>

<dl>
<dd>

**$email:** `?string` — Where their email goes when you send by userId alone. For someone who is also a customer of your connected store, the address the store has is kept.
    
</dd>
</dl>

<dl>
<dd>

**$firstName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$lastName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$properties:** `?array` — Custom properties, merged into the profile's existing ones; null removes a key. Values are text, numbers, booleans or lists of text. At most 100 keys per request; a profile holds at most 200 keys and 32 KB. Reserved keys (email, phone, phone_number, first_name, last_name, and $-prefixed keys) are not stored as properties: they are ignored and listed in the response's ignoredKeys. New keys join the brand's property catalog.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;users-&gt;delete($clientId, $userId) -> ?PrivacyRequestResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Erases the person, for when they delete their account: as DELETE /profiles/{profileId}, and it cannot be undone. Their phones stop getting pushes, messages still waiting are not sent, and the content of sent ones is deleted. Everyone in the brand with the same email address counts as the same person. Follow it with GET /privacy-requests/{requestId}.

**Required scope:** `profiles:delete`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->users->delete(
    'clientId',
    'userId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$userId:** `string` — Your own ID for this person
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Profiles
<details><summary><code>$client-&gt;profiles-&gt;findByEmail($clientId, $request) -> ?ProfilesResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Every profile of the brand with this exact address (case-insensitive), with custom properties, email consent, suppression and list memberships. A brand can hold one person as several profiles (a store, an ESP and nexmail each write their own row); they are returned oldest first, and the list is empty when there is none. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `profiles:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->findByEmail(
    'clientId',
    new FindByEmailProfilesRequest([
        'email' => 'email',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$email:** `string` — Exact address, matched case-insensitively
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;upsert($clientId, $request) -> ?ProfileResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Upserts on externalId when given, else on email (case-insensitive), within the brand. Names are set when given; properties merge into the existing ones. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `profiles:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->upsert(
    'clientId',
    new ProfileInput([
        'email' => 'email',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$email:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$externalId:** `?string` — Your id for this person. Profiles match on it first, then on email. Unique per brand.
    
</dd>
</dl>

<dl>
<dd>

**$firstName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$lastName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$properties:** `?array` — Custom properties, merged into the profile's existing ones; null removes a key. Values are text, numbers, booleans or lists of text. At most 100 keys per request; a profile holds at most 200 keys and 32 KB. Reserved keys (email, phone, phone_number, first_name, last_name, and $-prefixed keys) are not stored as properties: they are ignored and listed in the response's ignoredKeys. New keys join the brand's property catalog.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;get($clientId, $profileId) -> ?ProfileDetailResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

One profile by its nexmail id: identifiers, names, custom properties, email consent, the suppression that blocks its address (if any) and its memberships of the brand's lists. 404 when the profile is not the brand's.

**Required scope:** `profiles:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->get(
    'clientId',
    'profileId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profileId:** `string` — The profile id nexmail returned
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;delete($clientId, $profileId) -> ?PrivacyRequestResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Erases the person this profile belongs to from the brand: the profile and every other profile of the brand with the same address, their identities, list memberships, consent records, flow runs and send history links, at once. Their events are deleted asynchronously, about 15 to 20 minutes later (ClickHouse rows are hidden from every read when that step runs and physically removed at the next merge of their parts); poll GET /privacy-requests/{requestId}. The address is kept only as a one-way hash, as an unsubscribe, so nexmail never mails the person again (from an import, a sync or an old send); a new signup by the person is new consent and lifts it. Daily metric counts keep the person's contribution, with no identifier. Other brands' data is never touched. Irreversible. This erases what nexmail holds: a full erasure also needs the person deleted in the brand's store (Shopify) and in Klaviyo, or their next sync brings the profile back; the tombstone still stops mail if it does. 404 when the profile is not the brand's.

**Required scope:** `profiles:delete`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->delete(
    'clientId',
    'profileId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profileId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;unsubscribe($clientId, $profileId, $request) -> ?ProfileUnsubscribeResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Brand-wide email unsubscribe, as the unsubscribe link in an email does: the profile leaves every list of the brand (pending signups included), its email consent becomes unsubscribed, its address is suppressed for the brand, and a consent record is written for each change. Only a new subscribe (a signup, or POST /lists/{listId}/subscribe) brings it back. already_unsubscribed means nothing changed. 404 when the profile is not the brand's.

**Required scope:** `lists:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->unsubscribe(
    'clientId',
    'profileId',
    new UnsubscribeProfilesRequest([
        'body' => new ProfileConsentChange([]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profileId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$request:** `ProfileConsentChange` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;suppress($clientId, $profileId, $request) -> ?ProfileSuppressResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Manual suppression: the address is never mailed by the brand again, whatever its list memberships, and a signup does not lift it (only the brand can, in the dashboard). Upgrades an earlier unsubscribe; a complaint, an imported or a manual suppression is left as it is and reported as already_suppressed. Writes a consent record when it changes something. 404 when the profile is not the brand's, 422 when it has no email address.

**Required scope:** `lists:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->suppress(
    'clientId',
    'profileId',
    new SuppressProfilesRequest([
        'body' => new ProfileConsentChange([]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profileId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$request:** `ProfileConsentChange` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;profiles-&gt;updateProperties($clientId, $profileId, $request) -> ?ProfilePropertiesResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Sets (null removes) custom properties on one profile by its nexmail id (the profileId a create or update returned). Values are checked against the brand's property catalog types, leniently; unknown keys are accepted and added to the catalog. Reserved keys (email, phone, phone_number, first_name, last_name, $-prefixed) are ignored and listed in ignoredKeys. 404 when the profile is not the brand's. 422 when a value does not fit its property's type, a key holds ] or |, or the profile would pass 200 keys or 32 KB.

**Required scope:** `profiles:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->profiles->updateProperties(
    'clientId',
    'profileId',
    new ProfilePropertiesInput([
        'properties' => [
            'key' => "value",
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profileId:** `string` — The profile id nexmail returned
    
</dd>
</dl>

<dl>
<dd>

**$properties:** `array` — Properties to set (null removes a key), at most 100. A key the brand's property catalog has must fit its type, leniently: "42" is a number, "yes" / "no" a boolean, an ISO 8601 date or an epoch number a date, comma separated text a list; a value that does not fit is refused with 422 (details name each key). An unknown key is accepted and joins the catalog with the type its value suggests. Reserved keys (email, phone, phone_number, first_name, last_name, $-prefixed) are ignored and listed in ignoredKeys; keys holding ] or | are refused with 422.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## PrivacyRequests
<details><summary><code>$client-&gt;privacyRequests-&gt;get($clientId, $requestId) -> ?PrivacyRequestResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

processing until the person's events are deleted (about 15 to 20 minutes after the request), then completed. 404 for a request of another brand.

**Required scope:** `profiles:delete`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->privacyRequests->get(
    'clientId',
    'requestId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$requestId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Lists
<details><summary><code>$client-&gt;lists-&gt;list($clientId) -> ?ListsResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Lists the brand sends to through nexmail, by name, with their subscribed member counts. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->list(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;lists-&gt;create($clientId, $request) -> ?CreateListResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Creates a list by name, optionally with double opt-in. A new list is open to browser signup forms unless openToForms is false. Names are unique per brand, case-insensitive: a live list with the name comes back as it is, with created false and its settings unchanged (so a retry is safe). 409 when the name belongs to a list that was deleted. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->create(
    'clientId',
    new CreateList([
        'name' => 'name',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$name:** `string` — Unique per brand, case-insensitive. A live list with this name is returned as it is.
    
</dd>
</dl>

<dl>
<dd>

**$doubleOptIn:** `?bool` — Confirm signups by email (double opt-in). Default false. Only applied when the list is created.
    
</dd>
</dl>

<dl>
<dd>

**$openToForms:** `?bool` — Let browser signup with the publishable key add people to the list. Default true. Only applied when the list is created.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;lists-&gt;subscribe($clientId, $listId, $request) -> ?SubscribeResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Creates or updates the profile like POST /profiles, then subscribes it with a consent record. Single opt-in lists subscribe the person at once. Double opt-in lists (the list's setting in nexmail) record the person as pending and send them a confirmation email; they are subscribed, and the list's flows start, only when they confirm. A repeat call within 24 hours sends no second email, and an unconfirmed signup expires after 7 days. There is no way to skip confirmation over the API: imports with existing consent go through the dashboard. A person who unsubscribed is subscribed again only through this call, which is a new consent and is recorded as one; it also lifts their unsubscribe from the brand. Suppressions for hard bounces, spam complaints and manual or imported suppressions are never lifted: the membership is recorded and suppressed comes back true (on a double opt-in list, no confirmation email is sent). already_subscribed means nothing changed and no consent record was written. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->subscribe(
    'clientId',
    'listId',
    new Subscribe([
        'email' => 'email',
        'consent' => new Consent([
            'source' => 'source',
        ]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$listId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$email:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$externalId:** `?string` — Your id for this person
    
</dd>
</dl>

<dl>
<dd>

**$firstName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$lastName:** `?string` 
    
</dd>
</dl>

<dl>
<dd>

**$consent:** `Consent` — Proof of the consent this subscribe rests on. Required: every subscribe is recorded.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;lists-&gt;subscribeBulk($clientId, $listId, $request) -> ?BulkSubscribeResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The single subscribe, for up to 100 people in one call, each with a result of their own in request order. The list's opt-in setting applies to everyone (pending and a confirmation email on a double opt-in list; there is no skip). Idempotent per person: someone already subscribed comes back already_subscribed with nothing written, and a pending person is not emailed again within 24 hours, so a retried call is safe. An address given twice is handled once. A person whose profile cannot be written (properties past the per-profile bounds) comes back failed, and the others are still subscribed. Each person may carry their own consent proof; the call's consent applies to the rest. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:write`  
**Rate limit:** This endpoint is expensive to serve and is metered more tightly than ordinary reads and writes. The budget is shared across every key in your organization. Read the `X-RateLimit-*` response headers for your current allowance.
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->subscribeBulk(
    'clientId',
    'listId',
    new BulkSubscribe([
        'profiles' => [
            new BulkSubscribeProfile([
                'email' => 'email',
            ]),
        ],
        'consent' => new Consent([
            'source' => 'source',
        ]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$listId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$profiles:** `array` — 1 to 100 people. An address given twice is handled once and reported for each.
    
</dd>
</dl>

<dl>
<dd>

**$consent:** `Consent` — Consent proof for everyone in the call who has none of their own
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;lists-&gt;members($clientId, $listId, $request) -> ?ListMembersResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Members of the list with their status (subscribed, pending or unsubscribed), oldest first, a page at a time: pass the response's nextCursor as cursor for the next page. Members who join during paging appear on a later page. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:read`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->members(
    'clientId',
    'listId',
    new MembersListsRequest([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$listId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$status:** `?string` — Only members in this status; default all
    
</dd>
</dl>

<dl>
<dd>

**$cursor:** `?string` — nextCursor from the previous page
    
</dd>
</dl>

<dl>
<dd>

**$limit:** `?int` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;lists-&gt;unsubscribe($clientId, $listId, $request) -> ?UnsubscribeResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Removes every profile of the brand with this email (case-insensitive) from the list, with a consent record per change. Other lists and the brand-wide email consent are unchanged. not_subscribed means nothing changed. Requires the brand to send through nexmail: 403 NATIVE_SENDING_DISABLED when the organization does not, 404 when the brand has no sending domain set up.

**Required scope:** `lists:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->lists->unsubscribe(
    'clientId',
    'listId',
    new Unsubscribe([
        'email' => 'email',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$listId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$email:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Events
<details><summary><code>$client-&gt;events-&gt;create($clientId, $request) -> ?EventResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Creates or updates the profile like POST /profiles (userId, email or externalId required), stores the event, and starts every live flow triggered by this metric for that profile if it consents to email marketing. Send a uniqueId to make retries safe: the same uniqueId is stored once and starts flows once. Refused with 422: a metric name nexmail writes itself (email engagement, bounces, subscribes, unsubscribes), or a new name once the brand already sends 200 distinct names. 'Placed Order' and the other commerce metrics are read as orders, product views, carts and checkouts by analytics. Requires the brand to send email or push through nexmail: 403 NATIVE_SENDING_DISABLED when it does neither, 404 when it sends email and has no sending domain set up.

**Required scope:** `events:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->events->create(
    'clientId',
    new Event([
        'metric' => 'metric',
        'profile' => new EventProfile([]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$metric:** `string` — The metric name, e.g. 'Signed Up'. Flows triggered by this metric start for the profile. A brand may send at most 200 distinct names; names nexmail writes itself (email engagement, bounces, subscribes and unsubscribes) are refused.
    
</dd>
</dl>

<dl>
<dd>

**$profile:** `EventProfile` — Who did it. Upserted like POST /profiles.
    
</dd>
</dl>

<dl>
<dd>

**$properties:** `?array` — Event payload, any JSON object up to 32768 bytes serialized. Stored with the event.
    
</dd>
</dl>

<dl>
<dd>

**$value:** `?float` — Monetary value of the event, if any (stored to 2 decimals)
    
</dd>
</dl>

<dl>
<dd>

**$time:** `?DateTime` — When it happened, ISO 8601. Defaults to now. At most 5 minutes in the future and 30 days in the past.
    
</dd>
</dl>

<dl>
<dd>

**$uniqueId:** `?string` — Your id for this event. A retry with the same uniqueId is accepted, stored once, and starts no flow a second time. Without it every call is a new event.
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## SendingDomains
<details><summary><code>$client-&gt;sendingDomains-&gt;getSendingDomain($clientId) -> ?SendingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

The domain, sender, verification status and sending state, with the DNS records to add and each record's status as of the last check, and whether a DMARC record covers the domain (its own, inherited from the organizational domain, or missing). sendingDomain is null until one is set up. 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:read` or `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->getSendingDomain(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;setUpSendingDomain($clientId, $request) -> ?SendingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Sets up the domain and sender and returns the DNS records to add: one DKIM TXT record, an MX and an SPF TXT record at send.<domain>, and a recommended DMARC TXT record (skip it when the domain or its parent already has one; two DMARC records break both). Idempotent: the same domain again keeps its DKIM key and verification and updates the sender. A different domain replaces the current one and restarts verification. Verification then runs on its own every five minutes for 72 hours; POST /sending-domain/verify checks now. Errors: 400 invalid_request (details.reason invalid_domain or invalid_sender), 409 conflict (details.reason sending_domain_taken when another brand uses the domain, sends_in_progress when changing the domain while sends are queued), 503 service_unavailable (details.reason sending_domain_provider_error). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->setUpSendingDomain(
    'clientId',
    new SetupSendingDomain([
        'domain' => 'domain',
        'fromAddress' => 'fromAddress',
        'fromName' => 'fromName',
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$domain:** `string` — A domain or subdomain the brand controls, e.g. mail.yourbrand.com. A subdomain keeps the root domain's mail untouched
    
</dd>
</dl>

<dl>
<dd>

**$fromAddress:** `string` — The From address; must end in @<domain>
    
</dd>
</dl>

<dl>
<dd>

**$fromName:** `string` — The From display name
    
</dd>
</dl>

<dl>
<dd>

**$replyTo:** `?string` — Reply-To, any domain
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;verifySendingDomain($clientId) -> ?SendingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Checks every record now and returns each one's status, plus the DMARC lookup. A failed domain starts over with a fresh 72 hours. Checks within 20 seconds of the last one return that result. DMARC never holds verification back. Errors: 404 not_found (details.reason sending_domain_not_found), 503 service_unavailable (details.reason sending_domain_provider_error). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->verifySendingDomain(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;getClickTrackingDomain($clientId) -> ?ClickTrackingStateResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Whether custom click tracking domains are offered (available), the CNAME target, the suggested host (click.<sending domain>), the host links use right now, and the domain with its status, the record to add and what is wrong when it is stuck. A pending domain is checked again when last checked over a minute ago. 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:read` or `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->getClickTrackingDomain(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;setUpClickTrackingDomain($clientId, $request) -> ?ClickTrackingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Needs a verified sending domain. Uses click.<sending domain> unless another subdomain is given; idempotent for the same host. Returns the one CNAME record to add. It must be DNS only (not proxied), and CAA records, if the domain has any, must allow amazon.com. Links switch over only after DNS, the certificate and an HTTPS check pass, within 72 hours. Errors: 400 invalid_request (details.reason invalid_hostname), 404 not_found (details.reason sending_domain_not_found), 409 conflict (details.reason sending_domain_not_verified, click_tracking_domain_exists or click_tracking_domain_taken), 503 service_unavailable (details.reason click_tracking_unavailable where the feature is not offered). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->setUpClickTrackingDomain(
    'clientId',
    new SetupClickTrackingDomain([]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$subdomain:** `?string` — Subdomain label under the sending domain (default "click"); a full host under the sending domain is accepted too. "send" is taken by the bounce records
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;removeClickTrackingDomain($clientId) -> ?ClickTrackingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Links and opens in new mail go back to the default tracking domain first, then the domain is marked removed. Links in mail already sent keep working. Returns the domain with status removed (or removing while the switch back is retried). Errors: 404 not_found (details.reason click_tracking_domain_not_found), 503 service_unavailable (details.reason click_tracking_unavailable, or click_tracking_reset_failed when the switch back failed; it is retried). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->removeClickTrackingDomain(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;sendingDomains-&gt;recheckClickTrackingDomain($clientId) -> ?ClickTrackingDomainResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Moves a pending domain along without waiting for the five-minute check. A failed domain starts over with a fresh 72 hours; an active one runs its HTTPS check. Errors: 404 not_found (details.reason click_tracking_domain_not_found), 503 service_unavailable (details.reason click_tracking_unavailable). Changes need the domains:write scope and a key minted by a member allowed to manage domains (403 forbidden otherwise). 403 NATIVE_SENDING_DISABLED when the brand does not send through nexmail; 404 not_found for a brand the key cannot reach.

**Required scope:** `domains:write`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->sendingDomains->recheckClickTrackingDomain(
    'clientId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

## Messages
<details><summary><code>$client-&gt;messages-&gt;send($clientId, $request) -> ?AcceptedSendResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Sends a push, an email, or both, to one person or to a list: a receipt, a login code, a new comment. Name people by email, by your own userId, or by both. It is accepted at once and sent within seconds; each person on each channel is a message of its own, to follow with GET /messages/{messageId}, GET /sends/{sendId} or the message.* webhooks. Someone who cannot be reached fails alone: their message comes back failed, with the reason, and the others go out. An address that bounced or complained is not sent to. A marketing unsubscribe does not stop these messages, so do not send marketing here. Send an Idempotency-Key to make retries safe.

**Required scope:** `messages:send`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->messages->send(
    'clientId',
    new SendMessagesRequest([
        'body' => new SendMessage([
            'to' => new MessageTo([]),
        ]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$idempotencyKey:** `?string` — Any string of yours, up to 255 characters, unique to this request. The same key with the same body returns the first answer, with Idempotent-Replayed: true, and sends nothing. With another body it is a 409.
    
</dd>
</dl>

<dl>
<dd>

**$request:** `SendMessage` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;messages-&gt;sendBatch($clientId, $request) -> ?AcceptedSendsResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

For content that differs per person: up to 100 sends, each as in POST /messages, and up to 1,000 people in all. The answer has one result per send, in your order. A malformed one refuses the whole request, and nothing is sent.

**Required scope:** `messages:send`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->messages->sendBatch(
    'clientId',
    new SendMessageBatch([
        'sends' => [
            new SendMessage([
                'to' => new MessageTo([]),
            ]),
        ],
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$idempotencyKey:** `?string` — Any string of yours, up to 255 characters, unique to this request. The same key with the same body returns the first answer, with Idempotent-Replayed: true, and sends nothing. With another body it is a 409.
    
</dd>
</dl>

<dl>
<dd>

**$sends:** `array` — Up to 100 sends, and 1,000 people in all of them together
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;messages-&gt;estimate($clientId, $request) -> ?SendEstimateResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

Takes the body of POST /messages and answers how many people each channel would reach, and why it would not reach the rest. Nothing is sent or stored.

**Required scope:** `messages:send`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->messages->estimate(
    'clientId',
    new EstimateMessagesRequest([
        'body' => new SendMessage([
            'to' => new MessageTo([]),
        ]),
    ]),
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$request:** `SendMessage` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;messages-&gt;get($clientId, $messageId) -> ?MessageResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

How far one message to one person got. Messages are kept for 30 days.

**Required scope:** `messages:send`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->messages->get(
    'clientId',
    'messageId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$messageId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

<details><summary><code>$client-&gt;messages-&gt;getSend($clientId, $sendId) -> ?SendTotalsResponse</code></summary>
<dl>
<dd>

#### 📝 Description

<dl>
<dd>

<dl>
<dd>

How many of one request's messages were sent, opened, failed and so on, per channel, and why they failed. Kept for 30 days.

**Required scope:** `messages:send`
</dd>
</dl>
</dd>
</dl>

#### 🔌 Usage

<dl>
<dd>

<dl>
<dd>

```php
$client->messages->getSend(
    'clientId',
    'sendId',
);
```
</dd>
</dl>
</dd>
</dl>

#### ⚙️ Parameters

<dl>
<dd>

<dl>
<dd>

**$clientId:** `string` 
    
</dd>
</dl>

<dl>
<dd>

**$sendId:** `string` 
    
</dd>
</dl>
</dd>
</dl>


</dd>
</dl>
</details>

