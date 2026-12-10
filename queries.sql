-- (a) Pending transfers older than one hour, with customer and recipient names.
SELECT
    transfers.id,
    customers.name AS customer_name,
    recipients.name AS recipient_name,
    transfers.amount,
    transfers.fee,
    transfers.total,
    transfers.created_at
FROM transfers
JOIN customers ON customers.id = transfers.customer_id
JOIN recipients ON recipients.id = transfers.recipient_id
WHERE transfers.status = 'PENDING'
  AND transfers.created_at < CURRENT_TIMESTAMP - INTERVAL '1 hour'
ORDER BY transfers.created_at ASC;

-- (b) Current-month transfer amounts and fees per customer, highest amount first.
SELECT
    customers.id AS customer_id,
    customers.name AS customer_name,
    SUM(transfers.amount) AS total_amount,
    SUM(transfers.fee) AS total_fees
FROM customers
JOIN transfers ON transfers.customer_id = customers.id
WHERE transfers.created_at >= DATE_TRUNC('month', CURRENT_TIMESTAMP)
  AND transfers.created_at < DATE_TRUNC('month', CURRENT_TIMESTAMP) + INTERVAL '1 month'
GROUP BY customers.id, customers.name
ORDER BY total_amount DESC, customers.id ASC;

-- (c) Customers who have never sent a transfer.
SELECT
    customers.id,
    customers.name,
    customers.email
FROM customers
WHERE NOT EXISTS (
    SELECT 1
    FROM transfers
    WHERE transfers.customer_id = customers.id
)
ORDER BY customers.id;